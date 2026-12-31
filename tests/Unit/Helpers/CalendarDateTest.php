<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\CalendarSystemEnum;
use App\Helpers\CalendarDate;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CalendarDateTest extends TestCase
{
    #[Test]
    public function it_finds_the_next_occurrence_of_a_chinese_date_without_a_year(): void
    {
        $date = new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: null, month: 1, day: 15);

        $this->assertSame('2027-02-20', $date->nextOccurrence(CarbonImmutable::parse('2026-12-17'))?->toDateString());
        $this->assertSame('2026-03-03', $date->nextOccurrence(CarbonImmutable::parse('2026-03-03'))?->toDateString());
    }

    #[Test]
    public function it_finds_the_occurrence_of_today_when_the_bound_is_west_of_utc(): void
    {
        $date = new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: null, month: 1, day: 13);

        $this->assertSame('2026-03-01', $date->nextOccurrence(CarbonImmutable::parse('2026-03-01', 'America/New_York'))?->toDateString());
    }

    #[Test]
    public function it_keeps_the_occurrence_on_the_last_day_when_the_bound_is_east_of_utc(): void
    {
        $date = new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: null, month: 1, day: 13);
        $occurrences = $date->occurrencesBetween(CarbonImmutable::parse('2026-02-20', 'Asia/Tokyo'), CarbonImmutable::parse('2026-03-01', 'Asia/Tokyo'));

        $this->assertSame(['2026-03-01'], $this->days($occurrences));
    }

    #[Test]
    public function it_gives_no_occurrence_before_the_year_of_the_date(): void
    {
        $date = new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: 5787, month: 1, day: 10);

        $this->assertSame(['2026-09-21', '2027-10-11'], $this->days($date->occurrencesBetween(CarbonImmutable::parse('2025-01-01'), CarbonImmutable::parse('2027-12-31'))));
        $this->assertNull($date->occurrenceIn(5786));
    }

    #[Test]
    public function it_keeps_a_chinese_leap_month_date_in_the_ordinary_month(): void
    {
        $date = new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: 2020, month: 4, day: 1, isLeapMonth: true);

        $this->assertSame('2020-05-23', $date->toGregorian()?->toDateString());
        $this->assertSame(['2020-05-23'], $this->days($date->occurrencesBetween(CarbonImmutable::parse('2020-01-01'), CarbonImmutable::parse('2020-12-31'))));
        $this->assertSame(['2025-04-28'], $this->days($date->occurrencesBetween(CarbonImmutable::parse('2025-01-01'), CarbonImmutable::parse('2025-12-31'))));
    }

    #[Test]
    public function it_moves_a_chinese_thirtieth_to_the_twenty_ninth_of_a_short_month(): void
    {
        $date = new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: null, month: 1, day: 30);

        $this->assertSame(['2021-03-12'], $this->days($date->occurrencesBetween(CarbonImmutable::parse('2021-01-01'), CarbonImmutable::parse('2021-12-31'))));
    }

    #[Test]
    public function it_follows_the_hebrew_customs_for_adar_and_the_thirtieth(): void
    {
        $adarI = new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: 5784, month: 6, day: 30, isLeapMonth: true);
        $adar = new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: 5785, month: 6, day: 14);
        $heshvan = new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: null, month: 2, day: 30);

        $this->assertSame('2025-03-30', $adarI->nextOccurrence(CarbonImmutable::parse('2024-12-01'))?->toDateString());
        $this->assertSame('2027-03-23', $adar->nextOccurrence(CarbonImmutable::parse('2026-12-01'))?->toDateString());
        $this->assertSame('2023-11-14', $heshvan->nextOccurrence(CarbonImmutable::parse('2023-10-01'))?->toDateString());
    }

    #[Test]
    public function it_moves_the_thirtieth_of_esfand_to_the_twenty_ninth_in_an_ordinary_year(): void
    {
        $date = new CalendarDate(calendar: CalendarSystemEnum::Persian, year: 1403, month: 12, day: 30);

        $this->assertSame('2025-03-20', $date->toGregorian()?->toDateString());
        $this->assertSame('2026-03-20', $date->nextOccurrence(CarbonImmutable::parse('2025-03-21'))?->toDateString());
    }

    #[Test]
    public function it_lists_one_occurrence_a_year_over_several_years(): void
    {
        $date = new CalendarDate(calendar: CalendarSystemEnum::IslamicCivil, year: null, month: 9, day: 1);

        $this->assertCount(3, $date->occurrencesBetween(CarbonImmutable::parse('2026-01-01'), CarbonImmutable::parse('2028-12-31')));
    }

    #[Test]
    public function it_gives_no_occurrence_when_the_month_or_the_day_is_unknown_or_the_range_is_unsupported(): void
    {
        $yearOnly = new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: 5750, month: null, day: null);
        $korean = new CalendarDate(calendar: CalendarSystemEnum::Korean, year: null, month: 1, day: 1);

        $this->assertSame([], $yearOnly->occurrencesBetween(CarbonImmutable::parse('2026-01-01'), CarbonImmutable::parse('2030-12-31')));
        $this->assertNull($korean->nextOccurrence(CarbonImmutable::parse('2050-06-01')));
    }

    #[Test]
    public function it_tells_a_valid_date_from_an_invalid_one(): void
    {
        $this->assertTrue(new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: 2020, month: 4, day: 1, isLeapMonth: true)->isValid());
        $this->assertFalse(new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: 2021, month: 4, day: 1, isLeapMonth: true)->isValid());
        $this->assertTrue(new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: null, month: 4, day: 30, isLeapMonth: true)->isValid());
        $this->assertFalse(new CalendarDate(calendar: CalendarSystemEnum::IslamicCivil, year: null, month: 13, day: 1)->isValid());
        $this->assertFalse(new CalendarDate(calendar: CalendarSystemEnum::Persian, year: null, month: 1, day: 1, isLeapMonth: true)->isValid());
        $this->assertTrue(new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: 5750, month: null, day: null)->isValid());
        $this->assertFalse(new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: null, month: null, day: 3)->isValid());
        $this->assertFalse(new CalendarDate(calendar: CalendarSystemEnum::Korean, year: 2050, month: 1, day: 1)->isValid());
    }

    #[Test]
    public function it_counts_the_years_in_its_own_calendar(): void
    {
        $date = new CalendarDate(calendar: CalendarSystemEnum::IslamicCivil, year: 1414, month: 9, day: 1);
        $occurrence = $date->nextOccurrence(CarbonImmutable::parse('2026-12-17'));
        $this->assertInstanceOf(CarbonImmutable::class, $occurrence);

        $this->assertSame(34, $date->yearsCountedOn($occurrence));
        $this->assertNull(new CalendarDate(calendar: CalendarSystemEnum::IslamicCivil, year: null, month: 9, day: 1)->yearsCountedOn($occurrence));
    }

    #[Test]
    public function it_formats_a_date_with_the_names_of_its_calendar(): void
    {
        $this->assertSame('Day 15 of the first month', new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: null, month: 1, day: 15)->format());
        $this->assertSame('14 Adar II 5784', new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: 5784, month: 6, day: 14)->format());
        $this->assertSame('1 Ramadan', new CalendarDate(calendar: CalendarSystemEnum::IslamicUmmAlQura, year: null, month: 9, day: 1)->format());
        $this->assertSame('1403', new CalendarDate(calendar: CalendarSystemEnum::Persian, year: 1403, month: null, day: null)->format());
    }

    /**
     * @param  list<CarbonImmutable>  $dates
     * @return list<string>
     */
    private function days(array $dates): array
    {
        return array_map(fn (CarbonImmutable $date): string => $date->toDateString(), $dates);
    }
}
