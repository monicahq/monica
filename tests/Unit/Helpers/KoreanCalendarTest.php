<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\ChineseCalendar;
use App\Helpers\KoreanCalendar;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KoreanCalendarTest extends TestCase
{
    #[Test]
    public function it_converts_every_month_start_of_the_reference_both_ways(): void
    {
        $calendar = new KoreanCalendar;
        [$first, $last] = $calendar->supportedRange();
        $checked = 0;

        foreach (file(base_path('tests/Fixtures/Calendars/korean-month-starts.txt'), FILE_IGNORE_NEW_LINES) as $line) {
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

        $this->assertSame(1855, $checked);
    }

    #[Test]
    public function it_differs_from_the_chinese_calendar_where_korea_reckons_at_its_own_meridian(): void
    {
        $this->assertSame('2027-02-07', new KoreanCalendar()->toGregorian(2027, 1, false, 1)?->toDateString());
        $this->assertSame('2027-02-06', new ChineseCalendar()->toGregorian(2027, 1, false, 1)?->toDateString());
    }

    #[Test]
    public function it_refuses_a_date_after_2049(): void
    {
        $this->assertNull(new KoreanCalendar()->toGregorian(2050, 1, false, 1));
    }
}
