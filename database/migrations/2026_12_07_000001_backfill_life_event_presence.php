<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Jobs\RecountLifeEventsOfContacts;
use App\Models\Contact;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const string PRESENCE_SHIPPED_AT = '2026-11-29 23:39:56';

    private const array SOURCES_ASKING_PRESENCE = ['contact', 'dashboard', 'api', 'mcp'];

    /** @var array<int, int> */
    private array $touchedContactIds = [];

    public function up(): void
    {
        $meByVault = DB::table('contacts')->where('is_me', true)->pluck('id', 'vault_id');

        DB::table('life_events')
            ->where('created_at', '>=', self::PRESENCE_SHIPPED_AT)
            ->orderBy('id')
            ->chunkById(200, function (Collection $lifeEvents) use ($meByVault): void {
                $participants = DB::table('life_event_participants')
                    ->whereIn('life_event_id', $lifeEvents->pluck('id'))
                    ->where('participant_type', Contact::class)
                    ->orderBy('position')
                    ->get()
                    ->groupBy('life_event_id');

                foreach ($lifeEvents as $lifeEvent) {
                    $me = $meByVault->get($lifeEvent->vault_id);

                    if ($me === null) {
                        continue;
                    }

                    $this->align($lifeEvent, (int) $me, $participants->get($lifeEvent->id, collect()));
                }
            });

        if ($this->touchedContactIds === []) {
            return;
        }

        RecountLifeEventsOfContacts::dispatch(contactIds: array_values(array_unique($this->touchedContactIds)))
            ->onQueue('low')
            ->delay(now()->addMinutes(5));
    }

    /** @param  Collection<int, object>  $participants */
    private function align(object $lifeEvent, int $me, Collection $participants): void
    {
        $listsMe = $participants->contains(fn (object $participant): bool => (int) $participant->participant_id === $me);
        $isAboutMe = (int) $participants->first()?->participant_id === $me;
        $askedPresence = in_array($lifeEvent->created_from, self::SOURCES_ASKING_PRESENCE, true);

        $wasThere = $askedPresence
            ? (bool) $lifeEvent->user_was_there || $isAboutMe
            : $listsMe;

        if ($wasThere === (bool) $lifeEvent->user_was_there && $wasThere === $listsMe) {
            return;
        }

        DB::table('life_events')->where('id', $lifeEvent->id)->update(['user_was_there' => $wasThere]);

        if ($wasThere && ! $listsMe) {
            DB::table('life_event_participants')->insert([
                'account_id' => $lifeEvent->account_id,
                'life_event_id' => $lifeEvent->id,
                'participant_type' => Contact::class,
                'participant_id' => $me,
                'position' => (int) $participants->max('position') + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (! $wasThere && $listsMe) {
            DB::table('life_event_participants')
                ->where('life_event_id', $lifeEvent->id)
                ->where('participant_type', Contact::class)
                ->where('participant_id', $me)
                ->delete();
        }

        DB::table('life_events')->where('id', $lifeEvent->id)->update([
            'participant_count' => DB::table('life_event_participants')->where('life_event_id', $lifeEvent->id)->count(),
        ]);

        array_push($this->touchedContactIds, $me, ...$participants->pluck('participant_id')->map(fn (mixed $id): int => (int) $id)->all());
    }
};
