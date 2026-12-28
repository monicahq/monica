<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\CalendarSystemEnum;
use App\Enums\FilterOperatorEnum;
use App\Enums\FilterValueEnum;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * The date comparisons every criterion holding a date shares. Days are the reader's days: today and
 * "in thirty days" are computed in their timezone, then a moment stored in UTC is compared with the
 * bounds of those days, and a calendar date with the dates themselves. A date whose year is unknown
 * never meets a comparison that needs one, and one whose month is unknown never meets a month.
 */
class FilterDates
{
    /** @var list<FilterOperatorEnum> */
    public const array MOMENT_OPERATORS = [
        FilterOperatorEnum::IsOn,
        FilterOperatorEnum::IsBefore,
        FilterOperatorEnum::IsAfter,
        FilterOperatorEnum::IsBetween,
        FilterOperatorEnum::IsToday,
        FilterOperatorEnum::IsInThePast,
        FilterOperatorEnum::IsInTheFuture,
        FilterOperatorEnum::WithinTheLast,
        FilterOperatorEnum::WithinTheNext,
        FilterOperatorEnum::MoreThanAgo,
        FilterOperatorEnum::MoreThanFromNow,
    ];

    /** @var list<FilterOperatorEnum> */
    public const array CALENDAR_OPERATORS = [
        ...self::MOMENT_OPERATORS,
        FilterOperatorEnum::IsInMonth,
        FilterOperatorEnum::OccursToday,
        FilterOperatorEnum::OccursThisMonth,
        FilterOperatorEnum::OccursWithinTheNext,
    ];

    /** @var list<string> */
    public const array UNITS = ['days', 'weeks', 'months', 'years'];

    public static function valueKind(FilterOperatorEnum $operator): FilterValueEnum
    {
        return match ($operator) {
            FilterOperatorEnum::IsOn, FilterOperatorEnum::IsBefore, FilterOperatorEnum::IsAfter => FilterValueEnum::Date,
            FilterOperatorEnum::IsBetween => FilterValueEnum::DateRange,
            FilterOperatorEnum::IsInMonth => FilterValueEnum::Month,
            FilterOperatorEnum::WithinTheLast, FilterOperatorEnum::WithinTheNext,
            FilterOperatorEnum::MoreThanAgo, FilterOperatorEnum::MoreThanFromNow,
            FilterOperatorEnum::OccursWithinTheNext => FilterValueEnum::Duration,
            default => FilterValueEnum::None,
        };
    }

    /**
     * Narrow to the rows whose moment, stored in UTC, falls on the days the operator names.
     */
    public static function applyToMoment(Builder $query, string $column, FilterOperatorEnum $operator, mixed $value, FilterScope $scope): void
    {
        [$from, $until] = self::bounds($operator, $value, $scope->today());

        $query->whereNotNull($column);

        if ($from instanceof CarbonImmutable) {
            $query->where($column, '>=', $from->utc()->toDateTimeString());
        }

        if ($until instanceof CarbonImmutable) {
            $query->where($column, '<', $until->utc()->toDateTimeString());
        }
    }

    /**
     * Narrow to the rows whose day, stored at midnight with no timezone of its own, is one of the
     * days the operator names. Last in touch and the last life event are days like this, worked
     * out from the date an event happened on, so the reader's timezone must not move them: west
     * of UTC, comparing them as moments would read every such day as the day before.
     */
    public static function applyToDay(Builder $query, string $column, FilterOperatorEnum $operator, mixed $value, FilterScope $scope): void
    {
        [$from, $until] = self::bounds($operator, $value, $scope->today());

        $query->whereNotNull($column);

        if ($from instanceof CarbonImmutable) {
            $query->where($column, '>=', "{$from->toDateString()} 00:00:00");
        }

        if ($until instanceof CarbonImmutable) {
            $query->where($column, '<', "{$until->toDateString()} 00:00:00");
        }
    }

    /**
     * Narrow field values to those whose calendar date meets the operator, reading the year and
     * month only where they are known.
     */
    public static function applyToCalendarDate(Builder $query, FilterOperatorEnum $operator, mixed $value, FilterScope $scope): void
    {
        $today = $scope->today();

        if (in_array($operator, [FilterOperatorEnum::IsInMonth, FilterOperatorEnum::OccursToday, FilterOperatorEnum::OccursThisMonth, FilterOperatorEnum::OccursWithinTheNext], true)) {
            $query->where(function (Builder $query) use ($operator, $value, $today): void {
                $query->where(fn (Builder $query) => self::applyToAGregorianOccurrence($query, $operator, $value, $today))
                    ->orWhereExists(fn (Builder $query) => self::applyToAProjectedOccurrence($query, $operator, $value, $today));
            });

            return;
        }

        $query->whereNotNull('field_values.value_date')
            ->where('field_values.year_is_unknown', false)
            ->where('field_values.month_is_unknown', false);

        [$from, $until] = self::bounds($operator, $value, $today);

        if ($from instanceof CarbonImmutable) {
            $query->where('field_values.value_date', '>=', $from->toDateString());
        }

        if ($until instanceof CarbonImmutable) {
            $query->where('field_values.value_date', '<', $until->toDateString());
        }
    }

    /**
     * A Gregorian date comes round on its own month and day, which the database reads from the
     * date itself.
     */
    private static function applyToAGregorianOccurrence(Builder $query, FilterOperatorEnum $operator, mixed $value, CarbonImmutable $today): void
    {
        $query->where('field_values.calendar_system', CalendarSystemEnum::Gregorian->value)
            ->whereNotNull('field_values.value_date')
            ->where('field_values.month_is_unknown', false);

        $ranges = match ($operator) {
            FilterOperatorEnum::IsInMonth => [[(int) $value * 100 + 1, (int) $value * 100 + 31]],
            FilterOperatorEnum::OccursToday => OccurrenceWindow::between($today, $today),
            FilterOperatorEnum::OccursThisMonth => OccurrenceWindow::between($today->startOfMonth(), $today->endOfMonth()->startOfDay()),
            default => OccurrenceWindow::between($today, self::shift($today, $value, 1)),
        };

        $expression = OccurrenceWindow::dayExpression('field_values.value_date');

        $query->where(function (Builder $query) use ($ranges, $expression): void {
            foreach ($ranges as [$first, $last]) {
                $query->orWhereRaw("{$expression} between ? and ?", [$first, $last]);
            }
        });
    }

    /**
     * A date in another calendar comes round on days the database cannot work out, so they are
     * read from those written down for it. In month M means the next month M to come, this one
     * included.
     */
    private static function applyToAProjectedOccurrence(Builder $query, FilterOperatorEnum $operator, mixed $value, CarbonImmutable $today): void
    {
        $month = (int) $value;
        $nextMonthM = $today->startOfMonth()->setMonth($month)->addYears($month < $today->month ? 1 : 0);

        [$from, $to] = match ($operator) {
            FilterOperatorEnum::IsInMonth => [$nextMonthM, $nextMonthM->endOfMonth()],
            FilterOperatorEnum::OccursToday => [$today, $today],
            FilterOperatorEnum::OccursThisMonth => [$today->startOfMonth(), $today->endOfMonth()],
            default => [$today, self::shift($today, $value, 1)],
        };

        $query->select(DB::raw(1))
            ->from('recurring_date_occurrences')
            ->whereColumn('recurring_date_occurrences.field_value_id', 'field_values.id')
            ->whereBetween('recurring_date_occurrences.occurs_on', [$from->toDateString(), $to->toDateString()]);
    }

    /**
     * The first day an operator admits and the first day after it, either open.
     *
     * @return array{0: CarbonImmutable|null, 1: CarbonImmutable|null}
     */
    private static function bounds(FilterOperatorEnum $operator, mixed $value, CarbonImmutable $today): array
    {
        return match ($operator) {
            FilterOperatorEnum::IsOn => [self::date($value, $today), self::date($value, $today)->addDay()],
            FilterOperatorEnum::IsBefore => [null, self::date($value, $today)],
            FilterOperatorEnum::IsAfter => [self::date($value, $today)->addDay(), null],
            FilterOperatorEnum::IsBetween => [self::date(is_array($value) ? ($value[0] ?? null) : null, $today), self::date(is_array($value) ? ($value[1] ?? null) : null, $today)->addDay()],
            FilterOperatorEnum::IsToday => [$today, $today->addDay()],
            FilterOperatorEnum::IsInThePast => [null, $today],
            FilterOperatorEnum::IsInTheFuture => [$today->addDay(), null],
            FilterOperatorEnum::WithinTheLast => [self::shift($today, $value, -1), $today->addDay()],
            FilterOperatorEnum::WithinTheNext => [$today, self::shift($today, $value, 1)->addDay()],
            FilterOperatorEnum::MoreThanAgo => [null, self::shift($today, $value, -1)],
            FilterOperatorEnum::MoreThanFromNow => [self::shift($today, $value, 1)->addDay(), null],
            default => [null, null],
        };
    }

    /** The day a duration away from a day, earlier when the direction is negative. */
    public static function shift(CarbonImmutable $day, mixed $duration, int $direction): CarbonImmutable
    {
        $amount = (int) (is_array($duration) ? ($duration['amount'] ?? 0) : 0) * $direction;
        $unit = is_array($duration) ? ($duration['unit'] ?? 'days') : 'days';

        return match ($unit) {
            'weeks' => $day->addWeeks($amount),
            'months' => $day->addMonthsNoOverflow($amount),
            'years' => $day->addYearsNoOverflow($amount),
            default => $day->addDays($amount),
        };
    }

    private static function date(mixed $value, CarbonImmutable $today): CarbonImmutable
    {
        return CarbonImmutable::createFromFormat('!Y-m-d', (string) $value, $today->getTimezone()) ?: $today;
    }
}
