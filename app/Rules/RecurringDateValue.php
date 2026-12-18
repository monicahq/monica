<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Rules;

use App\Enums\CalendarSystemEnum;
use App\Helpers\CalendarDate;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;
use Illuminate\Translation\PotentiallyTranslatedString;
use Override;

/**
 * A recurring date is a Gregorian date, or its year, month and day in the calendar named beside
 * it: `calendars.{field}` for a field, `calendars.{field}` inside the repetition for a field of a
 * repeater.
 */
class RecurringDateValue implements DataAwareRule, ValidationRule
{
    /** @var array<string, mixed> */
    private array $data = [];

    /** @param  array<string, mixed>  $data */
    #[Override]
    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    /** @param  Closure(string, string|null=): PotentiallyTranslatedString  $fail */
    #[Override]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $name = data_get($this->data, $this->calendarKeyOf($attribute));
        $calendar = is_string($name) ? CalendarSystemEnum::tryFrom($name) : null;

        if ($calendar === null || $calendar->isGregorian()) {
            if (! $this->isAGregorianDate($value)) {
                $fail('validation.date')->translate();
            }

            return;
        }

        if (! is_array($value)) {
            $fail(__('Give the year, the month and the day of this date in its calendar.'));

            return;
        }

        if (! in_array($value['is_leap_month'] ?? false, [true, false, 1, 0, '1', '0'], true)) {
            $fail('validation.boolean')->translate(['attribute' => __('Month')]);

            return;
        }

        if (self::isEmptyControl($value)) {
            return;
        }

        foreach (['year', 'month', 'day'] as $part) {
            if (($value[$part] ?? null) !== null && $this->part($value[$part]) === null) {
                $fail('validation.integer')->translate(['attribute' => __($part)]);

                return;
            }
        }

        $date = new CalendarDate(
            calendar: $calendar,
            year: $this->part($value['year'] ?? null),
            month: $this->part($value['month'] ?? null),
            day: $this->part($value['day'] ?? null),
            isLeapMonth: filter_var($value['is_leap_month'] ?? false, FILTER_VALIDATE_BOOLEAN),
        );

        $refusal = self::refusalOf($date);

        if ($refusal !== null) {
            $fail($refusal);
        }
    }

    /** The sentence refusing a date its calendar does not hold, or null when it holds it. */
    public static function refusalOf(CalendarDate $date): ?string
    {
        if ($date->isValid()) {
            return null;
        }

        $system = $date->calendar->system();

        if ($date->year !== null && $system->monthsOf($date->year) === []) {
            [$first, $last] = $date->calendar->coveredYears();

            return __('This calendar covers :from to :to only.', ['from' => $first, 'to' => $last]);
        }

        if ($date->isLeapMonth && ! $system->hasLeapMonths()) {
            return __('This calendar has no leap month.');
        }

        if ($date->isLeapMonth && $date->year !== null && $date->month !== null && ! self::doublesTheMonth($date)) {
            return __('This year has no leap month :month.', ['month' => $date->month]);
        }

        if ($date->month === null || $date->day === null) {
            return __('Give a year, or a month and a day.');
        }

        return __('This day does not exist in that month.');
    }

    private static function doublesTheMonth(CalendarDate $date): bool
    {
        return array_any(
            $date->calendar->system()->monthsOf((int) $date->year),
            fn (array $month): bool => $month['month'] === $date->month && $month['isLeapMonth'],
        );
    }

    private function calendarKeyOf(string $attribute): string
    {
        if (str_contains($attribute, '.values.')) {
            return str_replace('.values.', '.calendars.', $attribute);
        }

        $fieldId = Str::after($attribute, 'fields.');

        return "calendars.{$fieldId}";
    }

    private function isAGregorianDate(mixed $value): bool
    {
        if (! is_string($value) || strtotime($value) === false) {
            return false;
        }

        $parts = date_parse($value);

        return $parts['year'] !== false && $parts['month'] !== false && $parts['day'] !== false
            && checkdate($parts['month'], $parts['day'], $parts['year']);
    }

    /** @param  array<array-key, mixed>  $value */
    public static function isEmptyControl(array $value): bool
    {
        return array_key_exists('month', $value) && array_key_exists('day', $value)
            && array_diff_key($value, array_flip(['year', 'month', 'day', 'is_leap_month'])) === []
            && ($value['year'] ?? null) === null && $value['month'] === null && $value['day'] === null
            && ! ($value['is_leap_month'] ?? false);
    }

    private function part(mixed $given): ?int
    {
        if (! is_int($given) && ! is_string($given)) {
            return null;
        }

        return filter_var($given, FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE);
    }
}
