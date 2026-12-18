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
 * The Hebrew calendar, computed from the molad and the postponements of the new year rather than
 * by ICU, since ICU 77 starts 5807 a day late (specs/199-alternative-calendar-systems, research R3).
 * Tishri is month 1 and Elul 12; Adar is month 6, and in a leap year Adar I is month 6 doubled while
 * Adar II is the ordinary 6, so a date of Adar falls in Adar II of a leap year and a date of Adar I
 * in Adar of an ordinary year. A thirtieth missing from Heshvan, Kislev or Adar I falls on the first
 * of the next month.
 */
class HebrewCalendar implements CalendarSystem
{
    private const string FIRST_DAY = '1900-01-01';

    private const string LAST_DAY = '2100-12-31';

    private const int EPOCH_IN_UNIX_DAYS = -2092590;

    private const int PARTS_IN_A_DAY = 25920;

    /** @var array<int, int> */
    private const array LONGEST_MONTHS = [1 => 30, 2 => 30, 3 => 30, 4 => 29, 5 => 30, 6 => 30, 7 => 30, 8 => 29, 9 => 30, 10 => 29, 11 => 30, 12 => 29];

    /** @return array{CarbonImmutable, CarbonImmutable} */
    public function supportedRange(): array
    {
        return [CarbonImmutable::parse(self::FIRST_DAY, 'UTC'), CarbonImmutable::parse(self::LAST_DAY, 'UTC')];
    }

    public function hasLeapMonths(): bool
    {
        return true;
    }

    /** @return list<array{month: int, isLeapMonth: bool, days: int}> */
    public function monthsOf(int $year): array
    {
        if ($year < 1 || $year > 9999) {
            return [];
        }

        [$first, $last] = $this->supportedRange();
        $start = $this->dateOf($this->newYear($year));

        if ($start->greaterThan($last) || $start->lessThan($first->subYear())) {
            return [];
        }

        $length = $this->newYear($year + 1) - $this->newYear($year);
        $months = [
            ['month' => 1, 'isLeapMonth' => false, 'days' => 30],
            ['month' => 2, 'isLeapMonth' => false, 'days' => $length % 10 === 5 ? 30 : 29],
            ['month' => 3, 'isLeapMonth' => false, 'days' => $length % 10 === 3 ? 29 : 30],
            ['month' => 4, 'isLeapMonth' => false, 'days' => 29],
            ['month' => 5, 'isLeapMonth' => false, 'days' => 30],
        ];

        if ($this->isLeapYear($year)) {
            $months[] = ['month' => 6, 'isLeapMonth' => true, 'days' => 30];
        }

        foreach ([6 => 29, 7 => 30, 8 => 29, 9 => 30, 10 => 29, 11 => 30, 12 => 29] as $month => $days) {
            $months[] = ['month' => $month, 'isLeapMonth' => false, 'days' => $days];
        }

        return $months;
    }

    public function mayExist(int $month, bool $isLeapMonth, int $day): bool
    {
        if ($isLeapMonth && $month !== 6) {
            return false;
        }

        if ($month < 1 || $month > 12 || $day < 1) {
            return false;
        }

        if ($month === 6 && ! $isLeapMonth) {
            return $day <= 29;
        }

        return $day <= self::LONGEST_MONTHS[$month];
    }

    public function toGregorian(int $year, int $month, bool $isLeapMonth, int $day): ?CarbonImmutable
    {
        $offset = 0;

        foreach ($this->monthsOf($year) as $candidate) {
            if ($candidate['month'] !== $month || $candidate['isLeapMonth'] !== $isLeapMonth) {
                $offset += $candidate['days'];

                continue;
            }

            if ($day < 1 || $day > $candidate['days']) {
                return null;
            }

            $date = $this->dateOf($this->newYear($year) + $offset + $day - 1);
            [$first, $last] = $this->supportedRange();

            if ($date->lessThan($first) || $date->greaterThan($last)) {
                return null;
            }

            return $date;
        }

        return null;
    }

    public function fromGregorian(CarbonImmutable $date): ?CalendarDate
    {
        [$first, $last] = $this->supportedRange();
        $date = CarbonImmutable::parse($date->toDateString(), 'UTC');

        if ($date->lessThan($first) || $date->greaterThan($last)) {
            return null;
        }

        $dayNumber = intdiv($date->getTimestamp(), 86400);
        $year = $date->year + 3760;

        while ($this->newYear($year) > $dayNumber) {
            $year--;
        }

        while ($this->newYear($year + 1) <= $dayNumber) {
            $year++;
        }

        $day = $dayNumber - $this->newYear($year) + 1;

        foreach ($this->monthsOf($year) as $month) {
            if ($day <= $month['days']) {
                return new CalendarDate(CalendarSystemEnum::Hebrew, $year, $month['month'], $day, $month['isLeapMonth']);
            }

            $day -= $month['days'];
        }

        return null;
    }

    public function occurrenceIn(int $year, int $month, bool $isLeapMonth, int $day): ?CarbonImmutable
    {
        $isLeapMonth = $isLeapMonth && $this->isLeapYear($year);

        foreach ($this->monthsOf($year) as $candidate) {
            if ($candidate['month'] !== $month || $candidate['isLeapMonth'] !== $isLeapMonth) {
                continue;
            }

            if ($day > $candidate['days']) {
                return $this->toGregorian($year, $month, $isLeapMonth, $candidate['days'])?->addDay();
            }

            return $this->toGregorian($year, $month, $isLeapMonth, $day);
        }

        return null;
    }

    public function monthName(int $month, bool $isLeapMonth, ?int $year): string
    {
        if ($month === 6) {
            return $this->adar($isLeapMonth, $year);
        }

        return match ($month) {
            1 => __('Tishri'),
            2 => __('Heshvan'),
            3 => __('Kislev'),
            4 => __('Tevet'),
            5 => __('Shevat'),
            7 => __('Nisan'),
            8 => __('Iyar'),
            9 => __('Sivan'),
            10 => __('Tamuz'),
            11 => __('Av'),
            12 => __('Elul'),
        };
    }

    public function format(CalendarDate $date): string
    {
        if ($date->month === null || $date->day === null) {
            return (string) $date->year;
        }

        $dayAndMonth = $this->dayAndMonth($date->day, $date->month, $date->isLeapMonth, $date->year);

        if ($date->year === null) {
            return $dayAndMonth;
        }

        return __(':date :year', ['date' => $dayAndMonth, 'year' => $date->year]);
    }

    /**
     * The day inside its month, one wording per month, since several languages decline the month
     * after a number.
     *
     * @param  int<1, 12>  $month
     */
    public function dayAndMonth(int $day, int $month, bool $isLeapMonth, ?int $year): string
    {
        if ($month === 6 && $isLeapMonth) {
            return __(':day Adar I', ['day' => $day]);
        }

        if ($month === 6 && $year !== null && $this->isLeapYear($year)) {
            return __(':day Adar II', ['day' => $day]);
        }

        if ($month === 6) {
            return __(':day Adar', ['day' => $day]);
        }

        return match ($month) {
            1 => __(':day Tishri', ['day' => $day]),
            2 => __(':day Heshvan', ['day' => $day]),
            3 => __(':day Kislev', ['day' => $day]),
            4 => __(':day Tevet', ['day' => $day]),
            5 => __(':day Shevat', ['day' => $day]),
            7 => __(':day Nisan', ['day' => $day]),
            8 => __(':day Iyar', ['day' => $day]),
            9 => __(':day Sivan', ['day' => $day]),
            10 => __(':day Tamuz', ['day' => $day]),
            11 => __(':day Av', ['day' => $day]),
            12 => __(':day Elul', ['day' => $day]),
        };
    }

    private function adar(bool $isLeapMonth, ?int $year): string
    {
        if ($isLeapMonth) {
            return __('Adar I');
        }

        if ($year !== null && $this->isLeapYear($year)) {
            return __('Adar II');
        }

        return __('Adar');
    }

    private function isLeapYear(int $year): bool
    {
        return (7 * $year + 1) % 19 < 7;
    }

    /** The first of Tishri, in days since 1 January 1970. */
    private function newYear(int $year): int
    {
        $elapsed = $this->daysElapsedAtMolad($year);
        $next = $this->daysElapsedAtMolad($year + 1);
        $previous = $this->daysElapsedAtMolad($year - 1);

        $postponement = match (true) {
            $next - $elapsed === 356 => 2,
            $elapsed - $previous === 382 => 1,
            default => 0,
        };

        return self::EPOCH_IN_UNIX_DAYS + $elapsed + $postponement;
    }

    /** Days from the epoch to the molad of Tishri, moved off Sunday, Wednesday and Friday. */
    private function daysElapsedAtMolad(int $year): int
    {
        $months = intdiv(235 * $year - 234, 19);
        $parts = 12084 + 13753 * $months;
        $days = 29 * $months + intdiv($parts, self::PARTS_IN_A_DAY);

        return (3 * ($days + 1)) % 7 < 3 ? $days + 1 : $days;
    }

    private function dateOf(int $dayNumber): CarbonImmutable
    {
        return CarbonImmutable::createFromTimestampUTC($dayNumber * 86400);
    }
}
