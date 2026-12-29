<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use App\Actions\RecountsLifeEvents;
use App\Enums\DatePrecisionEnum;
use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Bring Last in touch and Last seen up to date for the people of a life event recorded ahead of its day,
 * now that the day has come. Nothing else writes when a date passes, so it runs nightly. Last in touch
 * looks at yesterday as well as today so that a missed run only delays a date rather than losing it.
 * That is not enough for a trip, which changes both dates every day, nor for Last seen, where a month,
 * a year or a decade only counts once it is over, so the job remembers the last day it finished and
 * catches up from there.
 */
class RecordLastInTouchOfTheDay implements ShouldQueue
{
    use Queueable;
    use RecountsLifeEvents;

    private const string LAST_SEEN_REFRESHED_ON = 'last-seen-refreshed-on';

    public function handle(): void
    {
        $today = CarbonImmutable::today();
        $refreshedOn = Cache::get(self::LAST_SEEN_REFRESHED_ON);
        $since = is_string($refreshedOn) ? CarbonImmutable::parse($refreshedOn)->startOfDay() : null;

        $lastInTouch = $this->lastInTouchContactIds($today, $since);

        $lastInTouch
            ->chunk(200)
            ->each(fn ($contactIds) => $this->recountLifeEventsOf($contactIds->all()));

        $this->lastSeenContactIds($today, $since)
            ->diff($lastInTouch)
            ->chunk(200)
            ->each(fn ($contactIds) => $this->recountLastSeenOf($contactIds->all()));

        Cache::forever(self::LAST_SEEN_REFRESHED_ON, $today->toDateString());
    }

    /** @return Collection<int, int> */
    private function lastInTouchContactIds(CarbonImmutable $today, ?CarbonImmutable $since): Collection
    {
        $yesterday = $today->subDay();
        $started = fn (): Builder => LifeEvent::query()
            ->whereDate('happened_on', '<=', $today)
            ->where('user_was_there', true)
            ->select('id');

        $periods = $started()
            ->where('date_precision', DatePrecisionEnum::Day)
            ->whereNotNull('ended_on')
            ->when($since instanceof CarbonImmutable, fn (Builder $query): Builder => $query->whereDate('ended_on', '>=', $yesterday->min($since)));

        return $this->participantsOf($started()->whereDate('happened_on', '>=', $yesterday))
            ->merge($this->participantsOf($periods))
            ->unique()
            ->values();
    }

    /**
     * Whoever met the user in person in a life event whose contribution may have changed since the
     * last run. Without a remembered day, everybody who ever met the user in person, and whoever still
     * points at a meeting, in case it has to be cleared.
     *
     * @return Collection<int, int>
     */
    private function lastSeenContactIds(CarbonImmutable $today, ?CarbonImmutable $since): Collection
    {
        $inPerson = fn (): Builder => LifeEvent::query()
            ->where('is_in_person', true)
            ->where('user_was_there', true)
            ->whereDate('happened_on', '<=', $today);

        if (! $since instanceof CarbonImmutable) {
            return $this->participantsOf($inPerson()->select('id'))
                ->merge(Contact::query()->whereNotNull('last_seen_life_event_id')->pluck('id'))
                ->unique()
                ->values();
        }

        $exactDays = $inPerson()
            ->where('date_precision', DatePrecisionEnum::Day)
            ->where(fn (Builder $query): Builder => $query
                ->whereDate('ended_on', '>=', $since)
                ->orWhere(fn (Builder $query): Builder => $query->whereNull('ended_on')->whereDate('happened_on', '>=', $since)));

        $periods = $inPerson()->where(fn (Builder $query): Builder => $query
            ->where(fn (Builder $query): Builder => $query->where('date_precision', DatePrecisionEnum::Month)->whereDate('happened_on', '>=', $since->startOfMonth()))
            ->orWhere(fn (Builder $query): Builder => $query->where('date_precision', DatePrecisionEnum::Year)->whereDate('happened_on', '>=', $since->startOfYear()))
            ->orWhere(fn (Builder $query): Builder => $query->where('date_precision', DatePrecisionEnum::Decade)->whereDate('happened_on', '>=', $since->setDate(intdiv($since->year, 10) * 10, 1, 1))));

        return $this->participantsOf($exactDays->select('id'))
            ->merge($this->participantsOf($periods->select('id')))
            ->unique()
            ->values();
    }

    /**
     * @param  Builder<LifeEvent>  $lifeEvents
     * @return Collection<int, int>
     */
    private function participantsOf(Builder $lifeEvents): Collection
    {
        return LifeEventParticipant::query()
            ->whereIn('life_event_id', $lifeEvents)
            ->where('participant_type', Contact::class)
            ->distinct()
            ->orderBy('participant_id')
            ->pluck('participant_id');
    }
}
