<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/**
 * The days of the year a date comes round on, written as month times one hundred plus day, so a
 * birthday in the next thirty days is one or two ranges of numbers whatever the year it was set in.
 * A date of 29 February comes round on 28 February in a year without one, as reminders already do.
 */
class OccurrenceWindow
{
    private const int FIRST_DAY = 101;

    private const int LAST_DAY = 1231;

    private const int LEAP_DAY = 229;

    /**
     * The inclusive ranges covering every day from one date to another.
     *
     * @return list<array{0: int, 1: int}>
     */
    public static function between(CarbonImmutable $from, CarbonImmutable $to): array
    {
        if ($from->diffInDays($to) >= 365) {
            return [[self::FIRST_DAY, self::LAST_DAY]];
        }

        $start = self::dayOf($from);
        $end = self::dayOf($to);

        $ranges = $from->year === $to->year
            ? [[$start, $end]]
            : [[$start, self::LAST_DAY], [self::FIRST_DAY, $end]];

        if ($end === 228 && ! $to->isLeapYear()) {
            $ranges[] = [self::LEAP_DAY, self::LEAP_DAY];
        }

        return $ranges;
    }

    /** The day a date names, as month times one hundred plus day. */
    public static function dayOf(CarbonImmutable $date): int
    {
        return $date->month * 100 + $date->day;
    }

    /** The same number read out of a date column, in the words of each database. */
    public static function dayExpression(string $column): string
    {
        return match (DB::connection()->getDriverName()) {
            'mysql', 'mariadb' => "(month({$column}) * 100 + day({$column}))",
            'pgsql' => "(cast(extract(month from {$column}) as integer) * 100 + cast(extract(day from {$column}) as integer))",
            default => "cast(strftime('%m%d', {$column}) as integer)",
        };
    }

    /** The month of a date column, in the words of each database. */
    public static function monthExpression(string $column): string
    {
        return match (DB::connection()->getDriverName()) {
            'mysql', 'mariadb' => "month({$column})",
            'pgsql' => "cast(extract(month from {$column}) as integer)",
            default => "cast(strftime('%m', {$column}) as integer)",
        };
    }
}
