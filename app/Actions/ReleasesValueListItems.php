<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Models\FieldValue;
use App\Models\ValueListItem;
use Illuminate\Database\Eloquent\Builder;

/**
 * Give back the uses of the value list items that field values about to be removed were counted in.
 */
trait ReleasesValueListItems
{
    /** @param Builder<FieldValue> $values */
    private function releaseTheChoicesOf(Builder $values): void
    {
        $taken = $values
            ->get(['value_list_item_id', 'value_list_item_ids'])
            ->flatMap(fn (FieldValue $value): array => [$value->value_list_item_id, ...($value->value_list_item_ids ?? [])])
            ->filter()
            ->countBy();

        foreach ($taken as $itemId => $total) {
            ValueListItem::query()
                ->whereKey($itemId)
                ->where('usage_count', '>=', $total)
                ->decrement('usage_count', $total);
        }
    }
}
