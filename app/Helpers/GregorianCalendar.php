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
 * The Gregorian calendar as the other calendars see it: what a date is converted to and from. A
 * Gregorian value itself is still read from `value_date` by the code that always read it, so
 * nothing here changes how an existing date behaves. The twenty ninth of February falls on the
 * twenty eighth in other years, as reminders already do.
 */
class GregorianCalendar implements CalendarSystem
{
    private const int LEAP_YEAR = 2024;

    /** @return array{CarbonImmutable, CarbonImmutable} */
    public function supportedRange(): array
    {
        return [CarbonImmutable::parse('0001-01-01', 'UTC'), CarbonImmutable::parse('9999-12-31', 'UTC')];
    }

    public function hasLeapMonths(): bool
    {
        return false;
    }

    /** @return list<array{month: int, isLeapMonth: bool, days: int}> */
    public function monthsOf(int $year): array
    {
        if ($year < 1 || $year > 9999) {
            return [];
        }

        return array_map(
            fn (int $month): array => ['month' => $month, 'isLeapMonth' => false, 'days' => CarbonImmutable::create($year, $month, 1)->daysInMonth],
            range(1, 12),
        );
    }

    public function mayExist(int $month, bool $isLeapMonth, int $day): bool
    {
        if ($isLeapMonth || $month < 1 || $month > 12) {
            return false;
        }

        return checkdate($month, $day, self::LEAP_YEAR);
    }

    public function toGregorian(int $year, int $month, bool $isLeapMonth, int $day): ?CarbonImmutable
    {
        if ($isLeapMonth || $year < 1 || $year > 9999 || ! checkdate($month, $day, $year)) {
            return null;
        }

        return CarbonImmutable::create($year, $month, $day, 0, 0, 0, 'UTC');
    }

    public function fromGregorian(CarbonImmutable $date): ?CalendarDate
    {
        return new CalendarDate(CalendarSystemEnum::Gregorian, $date->year, $date->month, $date->day);
    }

    public function occurrenceIn(int $year, int $month, bool $isLeapMonth, int $day): ?CarbonImmutable
    {
        if ($isLeapMonth || $month < 1 || $month > 12) {
            return null;
        }

        return $this->toGregorian($year, $month, false, min($day, CarbonImmutable::create($year, $month, 1)->daysInMonth));
    }

    public function monthName(int $month, bool $isLeapMonth, ?int $year): string
    {
        return CarbonImmutable::create(self::LEAP_YEAR, $month, 1)->locale(app()->getLocale())->isoFormat('MMMM');
    }

    public function format(CalendarDate $date): string
    {
        if ($date->month === null || $date->day === null) {
            return (string) $date->year;
        }

        $day = CarbonImmutable::create($date->year ?? self::LEAP_YEAR, $date->month, $date->day)->locale(app()->getLocale());

        return $day->isoFormat($date->year === null ? 'D MMMM' : 'D MMMM YYYY');
    }
}
