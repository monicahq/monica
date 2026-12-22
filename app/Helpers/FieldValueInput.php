<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\FieldTypeEnum;
use App\Models\FieldValue;
use Carbon\CarbonImmutable;

class FieldValueInput
{
    /**
     * A recurring date adds the calendar it is written in, its parts in that calendar (null for a
     * Gregorian date) and the next Gregorian day it falls on.
     *
     * @return array{value: mixed, label_id: int|null, label_wording: string|null, year_is_unknown: bool, month_is_unknown: bool, calendar?: string, calendar_date?: array{year: int|null, month: int|null, day: int|null, is_leap_month: bool}|null, next_occurrence_on?: string|null}|null
     */
    public static function of(FieldValue $value, ?string $timezone = null): ?array
    {
        $type = $value->field->type;

        if ($type->holdsAFile() || ! $type->storesValue() || $type->isRepeater()) {
            return null;
        }

        $carriesALabel = $type->usesALabelList();

        return [
            'value' => self::valueOf($value, $type),
            'label_id' => $carriesALabel ? $value->value_list_item_id : null,
            'label_wording' => $carriesALabel ? $value->label_wording : null,
            'year_is_unknown' => $value->year_is_unknown,
            'month_is_unknown' => $value->month_is_unknown,
            ...($type === FieldTypeEnum::RecurringDate ? self::calendarOf($value, $timezone) : []),
        ];
    }

    /** @return array{calendar: string, calendar_date: array{year: int|null, month: int|null, day: int|null, is_leap_month: bool}|null, next_occurrence_on: string|null} */
    private static function calendarOf(FieldValue $value, ?string $timezone): array
    {
        return [
            'calendar' => $value->calendar_system->value,
            'calendar_date' => $value->calendar_system->isGregorian() ? null : [
                'year' => $value->calendar_year,
                'month' => $value->calendar_month,
                'day' => $value->calendar_day,
                'is_leap_month' => $value->calendar_is_leap_month,
            ],
            'next_occurrence_on' => $value->calendarDate()?->nextOccurrence(CarbonImmutable::today($timezone))?->toDateString(),
        ];
    }

    private static function valueOf(FieldValue $value, FieldTypeEnum $type): mixed
    {
        return match ($type) {
            FieldTypeEnum::Textarea => $value->value_text,
            FieldTypeEnum::Number => self::number($value->value_number),
            FieldTypeEnum::Duration => $value->value_number === null ? null : (int) $value->value_number,
            FieldTypeEnum::Boolean => $value->value_boolean,
            FieldTypeEnum::Date, FieldTypeEnum::RecurringDate => $value->value_date?->format('Y-m-d'),
            FieldTypeEnum::Select, FieldTypeEnum::Radio => $value->value_list_item_id,
            FieldTypeEnum::Multiselect => array_map(intval(...), $value->value_list_item_ids ?? []),
            FieldTypeEnum::Address => self::address($value->value_json ?? []),
            FieldTypeEnum::Relation => $value->relatedContact->uuid ?? $value->relatedEntity?->uuid,
            default => $value->value_string,
        };
    }

    private static function number(int|float|string|null $stored): int|float|null
    {
        if ($stored === null) {
            return null;
        }

        $number = (float) $stored;

        return floor($number) === $number ? (int) $number : $number;
    }

    /**
     * @param  array<array-key, mixed>  $stored
     * @return array<string, string>
     */
    private static function address(array $stored): array
    {
        $address = [];

        foreach (FieldValue::ADDRESS_PARTS as $part) {
            $address[$part] = (string) ($stored[$part] ?? '');
        }

        $code = $stored['country_code'] ?? null;

        if (is_string($code) && $code !== '') {
            $address['country'] = $code;

            return $address;
        }

        if ($address['country'] !== '') {
            $address['country_name'] = $address['country'];
            $address['country'] = '';
        }

        return $address;
    }
}
