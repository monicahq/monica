<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels;

use App\Enums\CalendarSystemEnum;
use App\Helpers\CalendarDate;
use App\Models\User;
use App\ViewModels\CalendarDateControlViewModel;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CalendarDateControlViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_names_both_adars_in_a_leap_year(): void
    {
        $state = $this->stateOf(new CalendarDate(calendar: CalendarSystemEnum::Hebrew, year: 5784, month: null, day: null));

        $labels = array_column($state['months'], 'label');

        $this->assertCount(13, $labels);
        $this->assertContains('Adar I', $labels);
        $this->assertContains('Adar II', $labels);
        $this->assertNotContains('Adar', $labels);
    }

    #[Test]
    public function it_offers_every_leap_month_after_its_ordinary_one_when_the_year_is_unknown(): void
    {
        $state = $this->stateOf(new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: null, month: null, day: null));

        $this->assertCount(24, $state['months']);
        $this->assertSame(['value' => '4L', 'label' => 'leap fourth month', 'days' => 30], $state['months'][7]);
    }

    #[Test]
    public function it_offers_no_leap_month_in_a_calendar_without_one(): void
    {
        $state = $this->stateOf(new CalendarDate(calendar: CalendarSystemEnum::Persian, year: null, month: null, day: null));

        $this->assertCount(12, $state['months']);
        $this->assertSame(31, $state['months'][0]['days']);
    }

    #[Test]
    public function it_says_when_the_date_next_falls_and_keeps_no_gregorian_day_without_a_year(): void
    {
        CarbonImmutable::setTestNow('2026-12-17 10:00:00');

        $state = $this->stateOf(new CalendarDate(calendar: CalendarSystemEnum::Chinese, year: null, month: 1, day: 15));

        $this->assertSame('Next on 20/02/2027', $state['next']);
        $this->assertNull($state['gregorian']);
        $this->assertNull($state['refusal']);
    }

    #[Test]
    public function it_says_which_years_the_calendar_covers_when_asked_for_another(): void
    {
        $state = $this->stateOf(new CalendarDate(calendar: CalendarSystemEnum::IslamicUmmAlQura, year: 1300, month: null, day: null));

        $this->assertSame([], $state['months']);
        $this->assertSame('This calendar covers 1365 to 1500 only.', $state['refusal']);
    }

    /** @return array<string, mixed> */
    private function stateOf(CalendarDate $date): array
    {
        $user = User::factory()->create(['timezone' => 'UTC']);

        return new CalendarDateControlViewModel(user: $user, date: $date)->toArray();
    }
}
