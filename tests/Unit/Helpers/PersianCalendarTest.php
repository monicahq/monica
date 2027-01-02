<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\CalendarSystemEnum;
use App\Helpers\CalendarDate;
use App\Helpers\PersianCalendar;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PersianCalendarTest extends TestCase
{
    #[Test]
    public function it_starts_every_year_on_the_day_the_calendar_authority_publishes(): void
    {
        $calendar = new PersianCalendar;
        [$first, $last] = $calendar->supportedRange();
        $checked = 0;

        foreach (file(base_path('tests/Fixtures/Calendars/persian-new-years.txt'), FILE_IGNORE_NEW_LINES) as $line) {
            [$year, $day] = explode(' ', $line);

            if (! CarbonImmutable::parse($day)->betweenIncluded($first, $last)) {
                continue;
            }

            $calendarDate = $calendar->fromGregorian(CarbonImmutable::parse($day));
            $this->assertSame([(int) $year, 1, 1], [$calendarDate->year, $calendarDate->month, $calendarDate->day], $line);
            $this->assertSame($day, $calendar->toGregorian((int) $year, 1, false, 1)?->toDateString(), $line);
            $checked++;
        }

        $this->assertSame(201, $checked);
    }

    #[Test]
    public function it_keeps_the_thirty_first_of_the_first_six_months_without_a_year(): void
    {
        $this->assertTrue(new CalendarDate(calendar: CalendarSystemEnum::Persian, year: null, month: 1, day: 31)->isValid());
        $this->assertFalse(new CalendarDate(calendar: CalendarSystemEnum::Persian, year: null, month: 7, day: 31)->isValid());
    }
}
