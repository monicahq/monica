<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const array LIST_OF_TYPE = [
        'email' => 'email_labels',
        'phone' => 'phone_labels',
        'address' => 'address_labels',
    ];

    public function up(): void
    {
        // A life event type keeps its email, phone and address fields without labels on purpose.
        $lifeEventSectionVersionIds = DB::table('structure_version_sections')
            ->join('structure_versions', 'structure_versions.id', '=', 'structure_version_sections.structure_version_id')
            ->join('structures', 'structures.id', '=', 'structure_versions.structure_id')
            ->where('structures.applies_to', 'life_event')
            ->distinct()
            ->pluck('structure_version_sections.section_version_id');

        DB::table('fields')
            ->whereIn('type', array_keys(self::LIST_OF_TYPE))
            ->whereNull('value_list_id')
            ->whereNotIn('section_version_id', $lifeEventSectionVersionIds)
            ->select(['id', 'account_id', 'type'])
            ->chunkById(500, function (Collection $fields): void {
                $lists = DB::table('value_lists')
                    ->whereIn('account_id', $fields->pluck('account_id')->unique())
                    ->whereIn('key', array_values(self::LIST_OF_TYPE))
                    ->where('is_shared', true)
                    ->whereNull('deleted_at')
                    ->get(['id', 'account_id', 'key'])
                    ->keyBy(fn (object $list): string => "{$list->account_id}:{$list->key}");

                foreach ($fields as $field) {
                    $list = $lists->get("{$field->account_id}:".self::LIST_OF_TYPE[$field->type]);

                    if ($list === null) {
                        continue;
                    }

                    DB::table('fields')
                        ->where('id', $field->id)
                        ->update(['value_list_id' => $list->id]);
                }
            });
    }
};
