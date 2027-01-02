<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\ChineseCalendar;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ChineseCalendarTest extends TestCase
{
    #[Test]
    public function it_converts_every_month_start_of_the_reference_both_ways(): void
    {
        $calendar = new ChineseCalendar;
        [$first, $last] = $calendar->supportedRange();
        $checked = 0;

        foreach (file(base_path('tests/Fixtures/Calendars/chinese-month-starts.txt'), FILE_IGNORE_NEW_LINES) as $line) {
            [$day, $year, $month, $leap] = explode(' ', $line);
            $date = CarbonImmutable::parse($day);

            if (! $date->betweenIncluded($first, $last)) {
                continue;
            }

            $calendarDate = $calendar->fromGregorian($date);
            $this->assertSame([(int) $year, (int) $month, 1, $leap === '1'], [$calendarDate->year, $calendarDate->month, $calendarDate->day, $calendarDate->isLeapMonth], $line);
            $this->assertSame($day, $calendar->toGregorian((int) $year, (int) $month, $leap === '1', 1)?->toDateString(), $line);
            $checked++;
        }

        $this->assertSame(2461, $checked);
    }

    #[Test]
    public function it_starts_the_year_2027_on_the_day_icu_gets_wrong(): void
    {
        $this->assertSame('2027-02-06', new ChineseCalendar()->toGregorian(2027, 1, false, 1)?->toDateString());
        $this->assertSame('2027-02-20', new ChineseCalendar()->toGregorian(2027, 1, false, 15)?->toDateString());
    }

    #[Test]
    public function it_refuses_a_leap_month_the_year_does_not_double_and_a_day_its_month_lacks(): void
    {
        $this->assertNull(new ChineseCalendar()->toGregorian(2020, 5, true, 1));
        $this->assertInstanceOf(CarbonImmutable::class, new ChineseCalendar()->toGregorian(2020, 4, true, 1));
        $this->assertNull(new ChineseCalendar()->toGregorian(2020, 4, true, 30));
    }

    #[Test]
    public function it_refuses_a_date_outside_its_tables(): void
    {
        $this->assertNull(new ChineseCalendar()->toGregorian(1900, 1, false, 1));
        $this->assertNull(new ChineseCalendar()->toGregorian(2100, 1, false, 1));
        $this->assertNull(new ChineseCalendar()->fromGregorian(CarbonImmutable::parse('2100-02-09')));
    }

    #[Test]
    public function it_names_a_date_in_words(): void
    {
        $this->assertSame('leap fourth month', new ChineseCalendar()->monthName(4, true, 2020));
    }

    #[Test]
    public function it_reads_a_date_by_its_day_whatever_its_timezone(): void
    {
        $date = new ChineseCalendar()->fromGregorian(CarbonImmutable::parse('2026-03-01', 'Asia/Tokyo'));

        $this->assertSame([2026, 1, 13], [$date?->year, $date?->month, $date?->day]);
    }
}
