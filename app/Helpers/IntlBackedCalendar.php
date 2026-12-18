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
use IntlCalendar;

/**
 * A calendar ICU computes with arithmetic rules. Those rules can still be wrong in one ICU version
 * (ICU 77 starts the Hebrew year 5807 a day late), so the tests compare every answer with the
 * reference of the calendar authority (research R3). A day missing from a year falls on the last day
 * of its month.
 */
abstract class IntlBackedCalendar implements CalendarSystem
{
    private const string FIRST_DAY = '1900-01-01';

    private const string LAST_DAY = '2100-12-31';

    abstract protected function calendar(): CalendarSystemEnum;

    abstract protected function icuName(): string;

    /**
     * The day inside its month, one wording per month, since several languages decline the month
     * after a number.
     *
     * @param  int<1, 12>  $month
     */
    abstract public function dayAndMonth(int $day, int $month, bool $isLeapMonth, ?int $year): string;

    /** @return array{CarbonImmutable, CarbonImmutable} */
    public function supportedRange(): array
    {
        return [CarbonImmutable::parse(self::FIRST_DAY, 'UTC'), CarbonImmutable::parse(self::LAST_DAY, 'UTC')];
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

        [$first, $last] = $this->supportedRange();
        $icu = $this->icu();
        $icu->clear();
        $icu->set(IntlCalendar::FIELD_EXTENDED_YEAR, $year);
        $icu->set(IntlCalendar::FIELD_DAY_OF_YEAR, 1);
        $start = $this->dateOf($icu);

        if ($start->greaterThan($last) || $start->lessThan($first->subYear())) {
            return [];
        }

        $months = [];

        while ($icu->get(IntlCalendar::FIELD_EXTENDED_YEAR) === $year) {
            $days = $icu->getActualMaximum(IntlCalendar::FIELD_DAY_OF_MONTH);
            $months[] = ['month' => $icu->get(IntlCalendar::FIELD_MONTH) + 1, 'isLeapMonth' => false, 'days' => $days];
            $icu->add(IntlCalendar::FIELD_DAY_OF_MONTH, $days);
        }

        return $months;
    }

    public function toGregorian(int $year, int $month, bool $isLeapMonth, int $day): ?CarbonImmutable
    {
        foreach ($this->monthsOf($year) as $candidate) {
            if ($candidate['month'] !== $month || $candidate['isLeapMonth'] !== $isLeapMonth) {
                continue;
            }

            if ($day < 1 || $day > $candidate['days']) {
                return null;
            }

            $icu = $this->icu();
            $icu->clear();
            $icu->set(IntlCalendar::FIELD_EXTENDED_YEAR, $year);
            $icu->set(IntlCalendar::FIELD_MONTH, $month - 1);
            $icu->set(IntlCalendar::FIELD_DAY_OF_MONTH, $day);
            $date = $this->dateOf($icu);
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

        $icu = $this->icu();
        $icu->setTime($date->addHours(12)->getTimestampMs());

        return new CalendarDate(
            calendar: $this->calendar(),
            year: $icu->get(IntlCalendar::FIELD_EXTENDED_YEAR),
            month: $icu->get(IntlCalendar::FIELD_MONTH) + 1,
            day: $icu->get(IntlCalendar::FIELD_DAY_OF_MONTH),
        );
    }

    public function occurrenceIn(int $year, int $month, bool $isLeapMonth, int $day): ?CarbonImmutable
    {
        foreach ($this->monthsOf($year) as $candidate) {
            if ($candidate['month'] === $month) {
                return $this->toGregorian($year, $month, false, min($day, $candidate['days']));
            }
        }

        return null;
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

    private function icu(): IntlCalendar
    {
        $icu = IntlCalendar::createInstance('UTC', "en@calendar={$this->icuName()}");
        $icu->setLenient(false);

        return $icu;
    }

    private function dateOf(IntlCalendar $icu): CarbonImmutable
    {
        return CarbonImmutable::createFromTimestampMs((int) $icu->getTime(), 'UTC')->startOfDay();
    }
}
