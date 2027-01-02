<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\DateFormatEnum;
use App\Enums\DatePrecisionEnum;
use App\Models\User;
use App\ViewModels\Vaults\LifeEventPeriod;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LifeEventPeriodTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_writes_both_days_and_counts_them(): void
    {
        $period = $this->period('2026-12-19', '2026-12-22');

        $this->assertSame('19 December 2026 to 22 December 2026 · 4 days', $period->label());
        $this->assertSame('19 December to 22 December · 4 days', $period->label('j F'));
    }

    #[Test]
    public function it_writes_both_years_when_they_differ(): void
    {
        $this->assertSame('30 December 2026 to 2 January 2027 · 4 days', $this->period('2026-12-30', '2027-01-02')->label('j F'));
    }

    #[Test]
    public function it_counts_the_days_across_a_clock_change(): void
    {
        $this->assertSame('3 days', $this->period('2026-03-28', '2026-03-30', timezone: 'Europe/Paris')->dayCount());
    }

    #[Test]
    public function it_counts_no_day_when_the_dates_are_less_precise(): void
    {
        $this->assertSame('Between March 2026 and May 2026', $this->period('2026-03-01', '2026-05-01', DatePrecisionEnum::Month)->label('j F'));
        $this->assertSame('Date unknown', $this->period('2026-03-01', '2026-05-01', DatePrecisionEnum::Unknown)->label('j F'));
    }

    private function period(string $start, string $end, DatePrecisionEnum $precision = DatePrecisionEnum::Day, string $timezone = 'UTC'): LifeEventPeriod
    {
        return new LifeEventPeriod(
            user: User::factory()->make(['date_format' => DateFormatEnum::MonthSpelled]),
            start: CarbonImmutable::parse($start, $timezone),
            end: CarbonImmutable::parse($end, $timezone),
            precision: $precision,
        );
    }
}
