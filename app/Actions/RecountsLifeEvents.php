<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Models\Contact;
use App\Models\LifeEventParticipant;
use App\Models\LifeEventType;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

/**
 * The count of life events a contact took part in, the date of the latest, and the date of the latest
 * already past that the user was there for and whose type updates Last in touch, worked out again from what is recorded.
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
            ->whereDate('life_events.happened_on', '<=', CarbonImmutable::today())
            ->whereIn('life_events.life_event_type_id', LifeEventType::query()->withTrashed()->select('id')->where('updates_last_in_touch', true))
            ->selectRaw('life_event_participants.participant_id, max(life_events.happened_on) as latest')
            ->toBase()
            ->pluck('latest', 'participant_id');

        $contacts = Contact::query()
            ->whereKey($contactIds)
            ->get(['id', 'life_event_count', 'last_life_event_at', 'last_interaction_at']);

        foreach ($contacts as $contact) {
            $count = (int) ($totals->get($contact->id)->life_event_count ?? 0);
            $latest = $this->startOfDay($totals->get($contact->id)?->latest);
            $latestInTouch = $this->startOfDay($lastInTouch->get($contact->id));

            if ($contact->life_event_count === $count
                && $contact->last_life_event_at?->toDateTimeString() === $latest?->toDateTimeString()
                && $contact->last_interaction_at?->toDateTimeString() === $latestInTouch?->toDateTimeString()) {
                continue;
            }

            Contact::query()->whereKey($contact->id)->update([
                'life_event_count' => $count,
                'last_life_event_at' => $latest,
                'last_interaction_at' => $latestInTouch,
            ]);
        }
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
