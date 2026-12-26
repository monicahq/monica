<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\DatePrecisionEnum;
use App\Models\Contact;
use App\Models\LifeEventParticipant;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * The count of life events a contact took part in, the date of the latest, and the date of the latest
 * already past that the user was there for, Last in touch, worked out again from what is recorded.
 * Last seen, the bounds of the latest meeting in person, is worked out in the same pass.
 *
 * Shared by the actions that take a life event away from somebody, because a removal cannot be undone
 * by a decrement: when the life event leaving was the latest, only the records say which one is now.
 */
trait RecountsLifeEvents
{
    /** @param  array<int, int>  $contactIds */
    private function recountLifeEventsOf(array $contactIds): void
    {
        $contactIds = array_values(array_unique($contactIds));

        if ($contactIds === []) {
            return;
        }

        $totals = $this->participationsOf($contactIds)
            ->selectRaw('life_event_participants.participant_id, count(distinct life_events.id) as life_event_count, max(life_events.happened_on) as latest')
            ->toBase()
            ->get()
            ->keyBy('participant_id');

        $lastInTouch = $this->participationsOf($contactIds)
            ->where('life_events.user_was_there', true)
            ->where(fn (Builder $query) => $this->whereTheDayHasCome($query))
            ->selectRaw('life_event_participants.participant_id, max(life_events.happened_on) as latest')
            ->toBase()
            ->pluck('latest', 'participant_id');

        $contacts = Contact::query()
            ->whereKey($contactIds)
            ->get(['id', 'is_me', 'life_event_count', 'last_life_event_at', 'last_interaction_at', 'last_seen_from', 'last_seen_to', 'last_seen_life_event_id']);

        $lastSeen = $this->lastSeenOf($contacts);

        foreach ($contacts as $contact) {
            $count = (int) ($totals->get($contact->id)->life_event_count ?? 0);
            $latest = $this->startOfDay($totals->get($contact->id)?->latest);
            $latestInTouch = $this->startOfDay($lastInTouch->get($contact->id));
            $seen = $lastSeen[$contact->id];

            if ($contact->life_event_count === $count
                && $contact->last_life_event_at?->toDateTimeString() === $latest?->toDateTimeString()
                && $contact->last_interaction_at?->toDateTimeString() === $latestInTouch?->toDateTimeString()
                && ! $this->lastSeenDiffers($contact, $seen)) {
                continue;
            }

            Contact::query()->whereKey($contact->id)->update([
                'life_event_count' => $count,
                'last_life_event_at' => $latest,
                'last_interaction_at' => $latestInTouch,
                ...$seen,
            ]);
        }
    }

    /**
     * A day has come once it has in UTC, or already has for a user of the account.
     *
     * @param  Builder<LifeEventParticipant>  $query
     */
    private function whereTheDayHasCome(Builder $query): void
    {
        $today = CarbonImmutable::today();

        $query->whereDate('life_events.happened_on', '<=', $today)
            ->orWhere(fn (Builder $ahead) => $ahead
                ->whereDate('life_events.happened_on', '<=', $today->addDay())
                ->whereIn('life_events.account_id', $this->accountsAheadOfUtc()));
    }

    /**
     * The accounts with a user for whom it is already tomorrow, as UTC counts it.
     *
     * @return Builder<User>
     */
    private function accountsAheadOfUtc(): Builder
    {
        $today = CarbonImmutable::today()->toDateString();

        $zones = User::query()
            ->distinct()
            ->pluck('timezone')
            ->filter(fn (?string $zone): bool => CarbonImmutable::now($zone ?: 'UTC')->toDateString() > $today)
            ->values()
            ->all();

        return User::query()->whereIn('timezone', $zones)->select('account_id');
    }

    /**
     * Work out Last seen alone, for the contacts whose counts and Last in touch cannot have changed.
     *
     * @param  array<int, int>  $contactIds
     */
    private function recountLastSeenOf(array $contactIds): void
    {
        $contactIds = array_values(array_unique($contactIds));

        if ($contactIds === []) {
            return;
        }

        $contacts = Contact::query()
            ->whereKey($contactIds)
            ->get(['id', 'is_me', 'last_seen_from', 'last_seen_to', 'last_seen_life_event_id']);

        foreach ($this->lastSeenOf($contacts) as $contactId => $seen) {
            if ($this->lastSeenDiffers($contacts->firstWhere('id', $contactId), $seen)) {
                Contact::query()->whereKey($contactId)->update($seen);
            }
        }
    }

    /**
     * The bounds of each contact's latest meeting in person, and the life event that shows it.
     *
     * A meeting counts once it has started, whatever its type says about Last in touch. Bounds say how
     * sure the date is, never how long it lasted: a trip contributes the latest day already elapsed, a
     * month, a year or a decade only once it is over and then all of its days. The two bounds are the
     * greatest start and the greatest end among the dated meetings. The source is the one with the
     * greatest start, then the finest precision, then the earliest created. A contact with only
     * undated meetings keeps both bounds empty and the earliest one as source.
     *
     * @param  Collection<int, Contact>  $contacts
     * @return array<int, array{last_seen_from: ?CarbonImmutable, last_seen_to: ?CarbonImmutable, last_seen_life_event_id: ?int}>
     */
    private function lastSeenOf(Collection $contacts): array
    {
        $today = CarbonImmutable::today();
        $ahead = $this->accountsAheadOfUtc()->pluck('account_id');
        $asked = $contacts->reject(fn (Contact $contact): bool => $contact->is_me)->pluck('id')->all();

        $meetings = $asked === []
            ? collect()
            : LifeEventParticipant::query()
                ->join('life_events', 'life_events.id', '=', 'life_event_participants.life_event_id')
                ->whereNull('life_events.deleted_at')
                ->where('life_event_participants.participant_type', Contact::class)
                ->whereIn('life_event_participants.participant_id', $asked)
                ->where('life_events.is_in_person', true)
                ->where('life_events.user_was_there', true)
                ->orderBy('life_events.id')
                ->toBase()
                ->get([
                    'life_event_participants.participant_id',
                    'life_events.id',
                    'life_events.account_id',
                    'life_events.happened_on',
                    'life_events.ended_on',
                    'life_events.date_precision',
                    'life_events.created_at',
                ])
                ->groupBy('participant_id');

        $seen = [];

        foreach ($contacts as $contact) {
            $own = $meetings->get($contact->id, collect());
            $seen[$contact->id] = $this->latestMeeting($own, $ahead->contains($own->first()?->account_id) ? $today->addDay() : $today);
        }

        return $seen;
    }

    /**
     * @param  Collection<int, object>  $meetings
     * @return array{last_seen_from: ?CarbonImmutable, last_seen_to: ?CarbonImmutable, last_seen_life_event_id: ?int}
     */
    private function latestMeeting(Collection $meetings, CarbonImmutable $today): array
    {
        $dated = [];
        $undated = [];

        foreach ($meetings as $meeting) {
            $precision = DatePrecisionEnum::from($meeting->date_precision);

            if ($precision === DatePrecisionEnum::Unknown) {
                $undated[] = $meeting;

                continue;
            }

            $days = $this->possibleDays($meeting, $precision, $today);

            if ($days !== null) {
                $dated[] = ['meeting' => $meeting, 'from' => $days[0], 'to' => $days[1], 'rank' => array_search($precision, [DatePrecisionEnum::Day, DatePrecisionEnum::Month, DatePrecisionEnum::Year, DatePrecisionEnum::Decade], true)];
            }
        }

        if ($dated !== []) {
            usort($dated, fn (array $a, array $b): int => [$b['from'], $a['rank'], $a['meeting']->created_at, $a['meeting']->id]
                <=> [$a['from'], $b['rank'], $b['meeting']->created_at, $b['meeting']->id]);

            return [
                'last_seen_from' => max(array_column($dated, 'from')),
                'last_seen_to' => max(array_column($dated, 'to')),
                'last_seen_life_event_id' => $dated[0]['meeting']->id,
            ];
        }

        usort($undated, fn (object $a, object $b): int => [$a->created_at, $a->id] <=> [$b->created_at, $b->id]);

        return [
            'last_seen_from' => null,
            'last_seen_to' => null,
            'last_seen_life_event_id' => $undated[0]->id ?? null,
        ];
    }

    /** @return array{CarbonImmutable, CarbonImmutable}|null the first and last day it may have been, or null while it has not happened yet */
    private function possibleDays(object $meeting, DatePrecisionEnum $precision, CarbonImmutable $today): ?array
    {
        $start = CarbonImmutable::parse($meeting->happened_on)->startOfDay();

        if ($precision === DatePrecisionEnum::Day) {
            if ($start->greaterThan($today)) {
                return null;
            }

            $end = $meeting->ended_on === null ? $start : CarbonImmutable::parse($meeting->ended_on)->startOfDay();
            $day = $end->greaterThan($start) ? $end->min($today) : $start;

            return [$day, $day];
        }

        $period = match ($precision) {
            DatePrecisionEnum::Month => [$start->startOfMonth(), $start->endOfMonth()->startOfDay()],
            DatePrecisionEnum::Year => [$start->startOfYear(), $start->endOfYear()->startOfDay()],
            default => [
                $start->setDate(intdiv($start->year, 10) * 10, 1, 1)->startOfDay(),
                $start->setDate(intdiv($start->year, 10) * 10 + 9, 12, 31)->startOfDay(),
            ],
        };

        return $period[1]->lessThan($today) ? $period : null;
    }

    /** @param  array{last_seen_from: ?CarbonImmutable, last_seen_to: ?CarbonImmutable, last_seen_life_event_id: ?int}  $seen */
    private function lastSeenDiffers(Contact $contact, array $seen): bool
    {
        return $contact->last_seen_from?->toDateString() !== $seen['last_seen_from']?->toDateString()
            || $contact->last_seen_to?->toDateString() !== $seen['last_seen_to']?->toDateString()
            || $contact->last_seen_life_event_id !== $seen['last_seen_life_event_id'];
    }

    /**
     * @param  array<int, int>  $contactIds
     * @return Builder<LifeEventParticipant>
     */
    private function participationsOf(array $contactIds): Builder
    {
        return LifeEventParticipant::query()
            ->join('life_events', 'life_events.id', '=', 'life_event_participants.life_event_id')
            ->whereNull('life_events.deleted_at')
            ->where('life_event_participants.participant_type', Contact::class)
            ->whereIn('life_event_participants.participant_id', $contactIds)
            ->groupBy('life_event_participants.participant_id');
    }

    private function startOfDay(?string $date): ?CarbonImmutable
    {
        return $date === null ? null : CarbonImmutable::parse($date)->startOfDay();
    }
}
