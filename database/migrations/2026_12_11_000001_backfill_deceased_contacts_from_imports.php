<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Helpers\DeathDate;
use App\Models\Contact;
use App\Models\LifeEvent;
use Carbon\CarbonImmutable;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const int PLACEHOLDER_YEAR = 1904;

    public function up(): void
    {
        $deathTypeIds = DB::table('life_event_types')
            ->whereNull('key')
            ->whereIn('name', $this->namesOfDeath())
            ->pluck('id');

        if ($deathTypeIds->isEmpty()) {
            return;
        }

        DB::table('account_import_items')
            ->join('account_imports', 'account_imports.id', '=', 'account_import_items.account_import_id')
            ->join('life_events', 'life_events.id', '=', 'account_import_items.record_id')
            ->join('users', 'users.id', '=', 'account_imports.user_id')
            ->join('life_event_types', 'life_event_types.id', '=', 'life_events.life_event_type_id')
            ->where('account_imports.source_format', 'monica_4')
            ->whereColumn('life_events.account_id', 'account_imports.account_id')
            ->whereColumn('life_events.updated_at', '<=', 'account_import_items.updated_at')
            ->whereColumn('life_event_types.updated_at', '<=', 'account_import_items.updated_at')
            ->where('account_import_items.record_type', LifeEvent::class)
            ->where('account_import_items.outcome', 'imported')
            ->whereNull('life_events.deleted_at')
            ->where('account_import_items.kind', 'life_event')
            ->whereNull('account_import_items.source_uuid')
            ->where('life_events.created_from', 'import')
            ->whereIn('life_events.life_event_type_id', $deathTypeIds)
            ->select(['account_import_items.id as import_item_id', 'life_events.id', 'life_events.vault_id', 'life_events.happened_on', 'life_events.date_precision', 'users.timezone'])
            ->chunkById(200, function (Collection $deaths): void {
                $subjects = DB::table('life_event_participants')
                    ->whereIn('life_event_id', $deaths->pluck('id'))
                    ->get(['life_event_id', 'participant_type', 'participant_id', 'position'])
                    ->groupBy('life_event_id')
                    ->filter(fn (Collection $participants): bool => $participants->count() === 1
                        && $participants->first()->participant_type === Contact::class
                        && (int) $participants->first()->position === 0)
                    ->map(fn (Collection $participants): int => (int) $participants->first()->participant_id);

                $contacts = Contact::query()->whereKey($subjects->values()->all())
                    ->where('is_me', false)
                    ->where('is_deceased', false)
                    ->with('birthday')
                    ->get()
                    ->keyBy('id');

                foreach ($deaths as $death) {
                    $contact = $contacts->get($subjects->get($death->id));

                    if (! $contact instanceof Contact || $contact->vault_id !== (int) $death->vault_id) {
                        continue;
                    }

                    $columns = $this->dateOf($death->happened_on, $death->date_precision);
                    $contact->forceFill($columns);
                    $date = DeathDate::of($contact);

                    if ($date->refusal($contact->birthday, CarbonImmutable::today($death->timezone)) !== null) {
                        $columns = ['deceased_on' => null, 'deceased_date_precision' => null, 'deceased_year_is_unknown' => false];
                    }

                    DB::table('contacts')
                        ->where('id', $contact->id)
                        ->where('is_deceased', false)
                        ->update(['is_deceased' => true, ...$columns]);
                }
            }, 'account_import_items.id', 'import_item_id');
    }

    /** @return list<string> */
    private function namesOfDeath(): array
    {
        $names = ['Death'];

        foreach (glob(lang_path('*.json')) ?: [] as $file) {
            $translations = json_decode((string) file_get_contents($file), true);

            if (is_array($translations) && is_string($translations['Death'] ?? null)) {
                $names[] = $translations['Death'];
            }
        }

        return array_values(array_unique($names));
    }

    /** @return array{deceased_on: string, deceased_date_precision: string, deceased_year_is_unknown: bool} */
    private function dateOf(string $happenedOn, string $precision): array
    {
        $date = substr($happenedOn, 0, 10);

        return match ($precision) {
            'unknown' => [
                'deceased_on' => self::PLACEHOLDER_YEAR.substr($date, 4),
                'deceased_date_precision' => 'day',
                'deceased_year_is_unknown' => true,
            ],
            'year' => ['deceased_on' => substr($date, 0, 4).'-01-01', 'deceased_date_precision' => 'year', 'deceased_year_is_unknown' => false],
            'month' => ['deceased_on' => substr($date, 0, 7).'-01', 'deceased_date_precision' => 'month', 'deceased_year_is_unknown' => false],
            default => ['deceased_on' => $date, 'deceased_date_precision' => 'day', 'deceased_year_is_unknown' => false],
        };
    }
};
