<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Jobs\RecountLifeEventsOfContacts;
use App\Models\Contact;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const string PRESENCE_SHIPPED_AT = '2026-11-29 23:39:56';

    public function up(): void
    {
        $typesNotUpdatingLastInTouch = DB::table('life_event_types')->where('updates_last_in_touch', false)->select('id');

        DB::table('life_events')
            ->where('created_at', '<', self::PRESENCE_SHIPPED_AT)
            ->where('user_was_there', true)
            ->whereIn('life_event_type_id', $typesNotUpdatingLastInTouch)
            ->whereNotExists(fn (Builder $query): Builder => $query
                ->select(DB::raw(1))
                ->from('life_event_participants')
                ->join('contacts', 'contacts.id', '=', 'life_event_participants.participant_id')
                ->whereColumn('life_event_participants.life_event_id', 'life_events.id')
                ->where('life_event_participants.participant_type', Contact::class)
                ->where('contacts.is_me', true))
            ->update(['user_was_there' => false]);

        $contactIds = DB::table('life_event_participants')
            ->where('participant_type', Contact::class)
            ->whereIn('life_event_id', DB::table('life_events')
                ->where('user_was_there', true)
                ->whereIn('life_event_type_id', $typesNotUpdatingLastInTouch)
                ->select('id'))
            ->distinct()
            ->pluck('participant_id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();

        if ($contactIds === []) {
            return;
        }

        RecountLifeEventsOfContacts::dispatch(contactIds: $contactIds)
            ->onQueue('low')
            ->delay(now()->addMinutes(5));
    }
};
