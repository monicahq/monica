<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Enums;

use App\Enums\TimeFormatEnum;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TimeFormatEnumTest extends TestCase
{
    #[Test]
    public function it_writes_a_time_on_a_twenty_four_hour_clock(): void
    {
        $time = Carbon::create(2026, 7, 31, 14, 30);

        $this->assertEquals('14:30', TimeFormatEnum::TwentyFourHour->format($time));
    }

    #[Test]
    public function it_writes_a_time_on_a_twelve_hour_clock(): void
    {
        $time = Carbon::create(2026, 7, 31, 14, 30);

        $this->assertEquals('2:30 PM', TimeFormatEnum::TwelveHour->format($time));
    }
}
