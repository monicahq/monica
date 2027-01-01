<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\UmmAlQuraCalendar;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UmmAlQuraCalendarTest extends TestCase
{
    #[Test]
    public function it_converts_every_month_start_of_the_reference_both_ways(): void
    {
        $calendar = new UmmAlQuraCalendar;
        [$first, $last] = $calendar->supportedRange();
        $checked = 0;

        foreach (file(base_path('tests/Fixtures/Calendars/umm-al-qura-month-starts.txt'), FILE_IGNORE_NEW_LINES) as $line) {
            [$day, $year, $month] = explode(' ', $line);
            $date = CarbonImmutable::parse($day);

            if (! $date->betweenIncluded($first, $last)) {
                continue;
            }

            $calendarDate = $calendar->fromGregorian($date);
            $this->assertSame([(int) $year, (int) $month, 1], [$calendarDate->year, $calendarDate->month, $calendarDate->day], $line);
            $this->assertSame($day, $calendar->toGregorian((int) $year, (int) $month, false, 1)?->toDateString(), $line);
            $checked++;
        }

        $this->assertSame(1632, $checked);
    }

    #[Test]
    public function it_refuses_the_years_before_1365(): void
    {
        $this->assertNull(new UmmAlQuraCalendar()->toGregorian(1364, 1, false, 1));
        $this->assertSame('1945-12-05', new UmmAlQuraCalendar()->toGregorian(1365, 1, false, 1)?->toDateString());
    }
}
