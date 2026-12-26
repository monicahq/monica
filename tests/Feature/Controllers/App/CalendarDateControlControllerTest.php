<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CalendarDateControlControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_answers_the_months_of_the_year_asked_and_the_day_the_date_next_falls_on(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson(route('calendarDateControl.show', ['calendar' => 'hebrew', 'year' => 5784, 'month' => 6, 'is_leap_month' => 0, 'day' => 14]))
            ->assertOk()
            ->assertJsonStructure(['calendar', 'year', 'month', 'day', 'isLeapMonth', 'months' => [['value', 'label', 'days']], 'next', 'gregorian', 'refusal'])
            ->assertJsonCount(13, 'months')
            ->assertJsonPath('gregorian', '2024-03-24');
    }

    #[Test]
    public function it_writes_a_gregorian_day_in_the_calendar_asked(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson(route('calendarDateControl.show', ['calendar' => 'hebrew', 'from' => '2024-03-24']))
            ->assertOk()
            ->assertJsonPath('year', 5784)
            ->assertJsonPath('month', 6)
            ->assertJsonPath('isLeapMonth', false)
            ->assertJsonPath('day', 14);
    }

    #[Test]
    public function it_refuses_a_calendar_it_does_not_know(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('calendarDateControl.show', ['calendar' => 'mayan']))
            ->assertSessionHasErrors(['calendar']);
    }
}
