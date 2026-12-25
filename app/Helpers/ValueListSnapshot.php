<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Models\SectionVersion;
use App\Models\ValueList;
use App\Models\ValueListItem;
use Illuminate\Database\Eloquent\Collection;

class ValueListSnapshot
{
    /** @return array<int, array<string, mixed>> */
    public static function of(SectionVersion $sectionVersion): array
    {
        $ids = $sectionVersion->fields()->whereNotNull('value_list_id')->pluck('value_list_id')->unique();

        return self::ofLists(ValueList::query()->whereIn('id', $ids)->get());
    }

    /**
     * @param  Collection<array-key, ValueList>  $lists
     * @return array<int, array<string, mixed>>
     */
    public static function ofLists(Collection $lists): array
    {
        $lists->loadMissing('items');

        $snapshot = [];

        foreach ($lists as $list) {
            $snapshot[$list->id] = [
                'id' => $list->id,
                'key' => $list->key,
                'name' => $list->getRawOriginal('name'),
                'name_translation_key' => $list->name_translation_key,
                'items' => $list->items->sortBy('position')->values()->map(fn (ValueListItem $item): array => [
                    'id' => $item->id,
                    'key' => $item->key,
                    'label' => $item->getRawOriginal('label'),
                    'label_translation_key' => $item->label_translation_key,
                    'country_code' => $item->country_code,
                    'position' => $item->position,
                    'is_active' => $item->is_active,
                ])->all(),
            ];
        }

        return $snapshot;
    }
}
