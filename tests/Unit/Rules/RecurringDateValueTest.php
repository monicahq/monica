<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Rules;

use App\Rules\RecurringDateValue;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RecurringDateValueTest extends TestCase
{
    #[Test]
    public function it_refuses_invalid_calendar_parts(): void
    {
        $this->assertNotNull($this->refusalOf(['year' => 2020, 'is_leap_month' => true], 'chinese'));
        $this->assertNotNull($this->refusalOf(['month' => 1, 'day' => 1, 'is_leap_month' => 'maybe'], 'chinese'));
        $this->assertNotNull($this->refusalOf(['month' => true, 'day' => 1], 'chinese'));
        $this->assertNotNull($this->refusalOf(['year' => PHP_INT_MAX], 'hebrew'));
    }

    #[Test]
    public function it_takes_a_gregorian_date_when_no_other_calendar_is_named(): void
    {
        $this->assertNull($this->refusalOf('1965-03-15'));
        $this->assertNull($this->refusalOf('1965-03-15', 'gregorian'));
        $this->assertNotNull($this->refusalOf('1965-02-30'));
        $this->assertNotNull($this->refusalOf(['year' => 1965, 'month' => 3, 'day' => 15]));
    }

    #[Test]
    public function it_takes_the_parts_of_a_date_in_the_calendar_named_beside_it(): void
    {
        $this->assertNull($this->refusalOf(['year' => 2020, 'month' => 4, 'day' => 1, 'is_leap_month' => true], 'chinese'));
        $this->assertNull($this->refusalOf(['year' => null, 'month' => 6, 'day' => 14, 'is_leap_month' => true], 'hebrew'));
        $this->assertNull($this->refusalOf(['year' => 1360, 'month' => null, 'day' => null], 'persian'));
    }

    #[Test]
    public function it_says_why_a_date_does_not_exist_in_its_calendar(): void
    {
        $this->assertSame('This year has no leap month 4.', $this->refusalOf(['year' => 2021, 'month' => 4, 'day' => 1, 'is_leap_month' => true], 'chinese'));
        $this->assertSame('This day does not exist in that month.', $this->refusalOf(['year' => 2020, 'month' => 4, 'day' => 30, 'is_leap_month' => true], 'chinese'));
        $this->assertSame('This calendar covers 1900 to 2049 only.', $this->refusalOf(['year' => 2050, 'month' => 1, 'day' => 1], 'dangi'));
        $this->assertSame('This calendar has no leap month.', $this->refusalOf(['year' => null, 'month' => 1, 'day' => 1, 'is_leap_month' => true], 'persian'));
        $this->assertSame('Give a year, or a month and a day.', $this->refusalOf(['year' => null, 'month' => 3, 'day' => null], 'hebrew'));
        $this->assertSame('Give the year, the month and the day of this date in its calendar.', $this->refusalOf('2020-05-23', 'chinese'));
        $this->assertNotNull($this->refusalOf(['year' => 'soon', 'month' => 1, 'day' => 1], 'chinese'));
    }

    #[Test]
    public function it_reads_the_calendar_of_a_field_inside_a_repetition(): void
    {
        $validator = Validator::make(
            ['fields' => [3 => [['values' => [7 => ['year' => 2021, 'month' => 4, 'day' => 1, 'is_leap_month' => true]], 'calendars' => [7 => 'chinese']]]]],
            ['fields.3.*.values.7' => [new RecurringDateValue]],
        );

        $this->assertSame('This year has no leap month 4.', $validator->errors()->first('fields.3.0.values.7'));
    }

    private function refusalOf(mixed $value, ?string $calendar = null): ?string
    {
        $validator = Validator::make(
            ['fields' => [7 => $value], 'calendars' => [7 => $calendar]],
            ['fields.7' => [new RecurringDateValue]],
        );

        return $validator->errors()->first('fields.7') ?: null;
    }
}
