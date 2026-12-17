<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\HebrewCalendar;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class HebrewCalendarTest extends TestCase
{
    #[Test]
    public function it_converts_every_reference_date_both_ways(): void
    {
        $calendar = new HebrewCalendar;
        $lines = array_slice(file(base_path('tests/Fixtures/Calendars/hebrew.csv'), FILE_IGNORE_NEW_LINES), 1);

        foreach ($lines as $line) {
            [$day, $year, $month, $leap, $dayOfMonth] = explode(',', $line);
            $calendarDate = $calendar->fromGregorian(CarbonImmutable::parse($day));

            $this->assertSame([(int) $year, (int) $month, (int) $dayOfMonth, $leap === '1'], [$calendarDate->year, $calendarDate->month, $calendarDate->day, $calendarDate->isLeapMonth], $line);
            $this->assertSame($day, $calendar->toGregorian((int) $year, (int) $month, $leap === '1', (int) $dayOfMonth)?->toDateString(), $line);
        }

        $this->assertCount(216, $lines);
    }

    #[Test]
    public function it_lists_thirteen_months_in_a_leap_year_with_adar_i_doubling_adar(): void
    {
        $months = new HebrewCalendar()->monthsOf(5784);

        $this->assertCount(13, $months);
        $this->assertSame(['month' => 6, 'isLeapMonth' => true, 'days' => 30], $months[5]);
        $this->assertSame(['month' => 6, 'isLeapMonth' => false, 'days' => 29], $months[6]);
        $this->assertCount(12, new HebrewCalendar()->monthsOf(5785));
    }

    #[Test]
    public function it_names_adar_after_the_year(): void
    {
        $this->assertSame('Adar I', new HebrewCalendar()->monthName(6, true, 5784));
        $this->assertSame('Adar II', new HebrewCalendar()->monthName(6, false, 5784));
        $this->assertSame('Adar', new HebrewCalendar()->monthName(6, false, 5785));
        $this->assertSame('Adar', new HebrewCalendar()->monthName(6, false, null));
    }

    #[Test]
    public function it_refuses_adar_i_in_an_ordinary_year_and_a_leap_month_other_than_adar(): void
    {
        $this->assertNull(new HebrewCalendar()->toGregorian(5785, 6, true, 1));
        $this->assertFalse(new HebrewCalendar()->mayExist(7, true, 1));
    }
}
