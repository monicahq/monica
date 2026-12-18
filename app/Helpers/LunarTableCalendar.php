<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Contracts\CalendarSystem;
use App\Enums\CalendarSystemEnum;
use Carbon\CarbonImmutable;

/**
 * A lunar calendar read from a published table rather than computed, because ICU's computation
 * disagrees with the authorities (specs/199-alternative-calendar-systems, research R1). Each year of
 * the table holds the day it starts, one digit per month in the order the months come (1 for thirty
 * days, 0 for twenty nine), and the month the year doubles, 0 when it doubles none. A date comes
 * round in the ordinary month of its number, even when it was in a leap month and the year doubles
 * that month again, and a thirtieth falls on the twenty ninth.
 */
abstract class LunarTableCalendar implements CalendarSystem
{
    /** @var array<int, array{string, string, int}> */
    protected const array YEARS = [];

    protected const string END = '';

    abstract protected function calendar(): CalendarSystemEnum;

    /** @return array{CarbonImmutable, CarbonImmutable} */
    public function supportedRange(): array
    {
        return [
            CarbonImmutable::parse(static::YEARS[array_key_first(static::YEARS)][0], 'UTC'),
            CarbonImmutable::parse(static::END, 'UTC')->subDay(),
        ];
    }

    public function hasLeapMonths(): bool
    {
        return array_any(static::YEARS, fn (array $year): bool => $year[2] !== 0);
    }

    /** @return list<array{month: int, isLeapMonth: bool, days: int}> */
    public function monthsOf(int $year): array
    {
        if (! isset(static::YEARS[$year])) {
            return [];
        }

        [, $lengths, $leapMonth] = static::YEARS[$year];
        $months = [];
        $month = 1;

        foreach (str_split($lengths) as $index => $length) {
            $isLeapMonth = $leapMonth !== 0 && $index === $leapMonth;

            $months[] = [
                'month' => $isLeapMonth ? $leapMonth : $month,
                'isLeapMonth' => $isLeapMonth,
                'days' => $length === '1' ? 30 : 29,
            ];

            if (! $isLeapMonth) {
                $month++;
            }
        }

        return $months;
    }

    public function mayExist(int $month, bool $isLeapMonth, int $day): bool
    {
        if ($isLeapMonth && ! $this->hasLeapMonths()) {
            return false;
        }

        return $month >= 1 && $month <= 12 && $day >= 1 && $day <= 30;
    }

    public function toGregorian(int $year, int $month, bool $isLeapMonth, int $day): ?CarbonImmutable
    {
        $offset = 0;

        foreach ($this->monthsOf($year) as $candidate) {
            if ($candidate['month'] === $month && $candidate['isLeapMonth'] === $isLeapMonth) {
                if ($day < 1 || $day > $candidate['days']) {
                    return null;
                }

                return CarbonImmutable::parse(static::YEARS[$year][0], 'UTC')->addDays($offset + $day - 1);
            }

            $offset += $candidate['days'];
        }

        return null;
    }

    public function fromGregorian(CarbonImmutable $date): ?CalendarDate
    {
        $isoDate = $date->toDateString();

        foreach (static::YEARS as $year => [$start]) {
            $next = isset(static::YEARS[$year + 1]) ? static::YEARS[$year + 1][0] : static::END;

            if ($isoDate < $start || $isoDate >= $next) {
                continue;
            }

            $day = (int) CarbonImmutable::parse($start, 'UTC')->diffInDays(CarbonImmutable::parse($isoDate, 'UTC')) + 1;

            foreach ($this->monthsOf($year) as $month) {
                if ($day <= $month['days']) {
                    return new CalendarDate($this->calendar(), $year, $month['month'], $day, $month['isLeapMonth']);
                }

                $day -= $month['days'];
            }
        }

        return null;
    }

    public function occurrenceIn(int $year, int $month, bool $isLeapMonth, int $day): ?CarbonImmutable
    {
        foreach ($this->monthsOf($year) as $candidate) {
            if ($candidate['month'] === $month && ! $candidate['isLeapMonth']) {
                return $this->toGregorian($year, $month, false, min($day, $candidate['days']));
            }
        }

        return null;
    }
}
