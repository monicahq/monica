<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\IslamicCivilCalendar;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IslamicCivilCalendarTest extends TestCase
{
    #[Test]
    public function it_converts_every_reference_date_both_ways(): void
    {
        $calendar = new IslamicCivilCalendar;
        $lines = array_slice(file(base_path('tests/Fixtures/Calendars/islamic-civil.csv'), FILE_IGNORE_NEW_LINES), 1);

        foreach ($lines as $line) {
            [$day, $year, $month, $dayOfMonth] = explode(',', $line);
            $calendarDate = $calendar->fromGregorian(CarbonImmutable::parse($day));

            $this->assertSame([(int) $year, (int) $month, (int) $dayOfMonth], [$calendarDate->year, $calendarDate->month, $calendarDate->day], $line);
            $this->assertSame($day, $calendar->toGregorian((int) $year, (int) $month, false, (int) $dayOfMonth)?->toDateString(), $line);
        }

        $this->assertCount(216, $lines);
    }

    #[Test]
    public function it_refuses_a_date_after_2100(): void
    {
        $this->assertNull(new IslamicCivilCalendar()->fromGregorian(CarbonImmutable::parse('2101-01-01')));
    }
}
