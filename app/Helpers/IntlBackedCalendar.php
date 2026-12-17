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
 * A calendar ICU computes with fixed arithmetic rules, which is why its answers do not move from
 * one ICU version to the next (research R3). ICU's month indices are converted at this boundary.
 * A date missing from a year falls on the last day of its month, unless the calendar says otherwise.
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

    protected function icuMonth(int $month, bool $isLeapMonth): int
    {
        return $month - 1;
    }

    /** @return array{int, bool} */
    protected function monthOfIcu(int $index): array
    {
        return [$index + 1, false];
    }

    protected function dayMissingFrom(int $year, int $month, bool $isLeapMonth, int $days): ?CarbonImmutable
    {
        return $this->toGregorian($year, $month, $isLeapMonth, $days);
    }

    /** @return array{CarbonImmutable, CarbonImmutable} */
    public function supportedRange(): array
    {
        return [CarbonImmutable::parse(self::FIRST_DAY), CarbonImmutable::parse(self::LAST_DAY)];
    }

    public function hasLeapMonths(): bool
    {
        return false;
    }

    /** @return list<array{month: int, isLeapMonth: bool, days: int}> */
    public function monthsOf(int $year): array
    {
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
            [$month, $isLeapMonth] = $this->monthOfIcu($icu->get(IntlCalendar::FIELD_MONTH));
            $days = $icu->getActualMaximum(IntlCalendar::FIELD_DAY_OF_MONTH);
            $months[] = ['month' => $month, 'isLeapMonth' => $isLeapMonth, 'days' => $days];
            $icu->add(IntlCalendar::FIELD_DAY_OF_MONTH, $days);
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
            $icu->set(IntlCalendar::FIELD_MONTH, $this->icuMonth($month, $isLeapMonth));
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
        $date = $date->startOfDay();

        if ($date->lessThan($first) || $date->greaterThan($last)) {
            return null;
        }

        $icu = $this->icu();
        $icu->setTime(CarbonImmutable::parse("{$date->toDateString()} 12:00", 'UTC')->getTimestampMs());
        [$month, $isLeapMonth] = $this->monthOfIcu($icu->get(IntlCalendar::FIELD_MONTH));

        return new CalendarDate(
            calendar: $this->calendar(),
            year: $icu->get(IntlCalendar::FIELD_EXTENDED_YEAR),
            month: $month,
            day: $icu->get(IntlCalendar::FIELD_DAY_OF_MONTH),
            isLeapMonth: $isLeapMonth,
        );
    }

    public function occurrenceIn(int $year, int $month, bool $isLeapMonth, int $day): ?CarbonImmutable
    {
        $months = $this->monthsOf($year);
        $doubled = array_any($months, fn (array $candidate): bool => $candidate['month'] === $month && $candidate['isLeapMonth']);
        $isLeapMonth = $isLeapMonth && $doubled;

        foreach ($months as $candidate) {
            if ($candidate['month'] !== $month || $candidate['isLeapMonth'] !== $isLeapMonth) {
                continue;
            }

            if ($day > $candidate['days']) {
                return $this->dayMissingFrom($year, $month, $isLeapMonth, $candidate['days']);
            }

            return $this->toGregorian($year, $month, $isLeapMonth, $day);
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
