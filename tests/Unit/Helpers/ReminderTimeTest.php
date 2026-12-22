<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\ReminderTime;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ReminderTimeTest extends TestCase
{
    /** @return array<string, array{string}> */
    public static function times(): array
    {
        return [
            'midnight' => ['00:00'],
            'the last minute of the day' => ['23:59'],
            'hours and minutes' => ['09:00'],
            'with seconds, as the database gives it back' => ['09:00:00'],
            'the last second of the day' => ['23:59:59'],
        ];
    }

    /** @return array<string, array{string}> */
    public static function notTimes(): array
    {
        return [
            'nothing' => [''],
            'the end of the day written as 24:00' => ['24:00'],
            'an hour of one digit' => ['9:00'],
            'sixty minutes' => ['09:60'],
            'sixty seconds' => ['09:00:60'],
            'a fourth part' => ['09:00:00:00'],
            'a letter between the hour and the minutes' => ['9h00'],
            'a dash between the hour and the minutes' => ['09-00'],
            'a space before the hour' => [' 09:00'],
            'a word' => ['noon'],
            'a time with a meridiem' => ['09:00 AM'],
        ];
    }

    #[Test]
    #[DataProvider('times')]
    public function it_accepts_a_time_of_day(string $time): void
    {
        $this->assertTrue(ReminderTime::isATime($time));
    }

    #[Test]
    #[DataProvider('notTimes')]
    public function it_refuses_what_is_not_a_time_of_day(string $time): void
    {
        $this->assertFalse(ReminderTime::isATime($time));
    }
}
