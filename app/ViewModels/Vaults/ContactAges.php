<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\DefaultFieldEnum;
use App\Helpers\Birthday;
use App\Models\Contact;
use App\Models\FieldValue;
use Carbon\CarbonImmutable;

class ContactAges
{
    /**
     * How old each of these people is, asked for all of them at once so a long
     * list costs the same as a short one.
     *
     * A birthday is a field somebody's template may or may not ask for, so most
     * of them will have no row here at all. One recorded without a year is left
     * out too, and so is one recorded without a month: the column still holds a
     * date, and it is a placeholder that must never reach an age. Somebody who has died has no
     * current age, so they are left out as well.
     *
     * @param  array<int, mixed>  $ids
     * @return array<int, int>
     */
    public static function of(array $ids, CarbonImmutable $today): array
    {
        if ($ids === []) {
            return [];
        }

        $birthdays = FieldValue::query()
            ->attached()
            ->where('valuable_type', Contact::class)
            ->whereIn('valuable_id', $ids)
            ->whereNotIn('valuable_id', Contact::query()->whereColumn('contacts.id', 'field_values.valuable_id')->where('is_deceased', true)->select('id'))
            ->where('field_key', DefaultFieldEnum::Birthday->value)
            ->whereNull('field_value_row_id')
            ->where('year_is_unknown', false)
            ->where('month_is_unknown', false)
            ->whereNotNull('value_date')
            ->get(['valuable_id', 'value_date', 'year_is_unknown', 'month_is_unknown']);

        $ages = [];

        foreach ($birthdays as $birthday) {
            $age = new Birthday(value: $birthday, today: $today)->age();

            if ($age === null) {
                continue;
            }

            $ages[$birthday->valuable_id] = $age;
        }

        return $ages;
    }
}
