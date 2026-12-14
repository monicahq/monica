<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const array YEAR_FIELD_NAMES = [
        'Release year',
        'Year minted',
        'Year issued',
        'Year',
        'Vintage',
        'Model year',
        'Year of creation',
        'Year built',
    ];

    public function up(): void
    {
        // The default types wrote these names in the language of the account's user, so every language is matched.
        DB::table('possession_fields')
            ->where('kind', 'number')
            ->whereIn('name', $this->namesInEveryLanguage())
            ->update(['kind' => 'year', 'updated_at' => now()]);
    }

    /** @return list<string> */
    private function namesInEveryLanguage(): array
    {
        $names = self::YEAR_FIELD_NAMES;

        foreach (glob(lang_path('*.json')) ?: [] as $file) {
            $translations = json_decode((string) file_get_contents($file), true);

            foreach (self::YEAR_FIELD_NAMES as $name) {
                if (is_array($translations) && is_string($translations[$name] ?? null) && $translations[$name] !== '') {
                    $names[] = $translations[$name];
                }
            }
        }

        return array_values(array_unique($names));
    }
};
