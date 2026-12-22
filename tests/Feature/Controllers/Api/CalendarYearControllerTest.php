<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CalendarYearControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_the_months_of_a_year_with_its_leap_month_in_order(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->json('GET', '/api/v1/calendars/hebrew/years/5784');

        $response->assertOk();
        $response->assertJsonCount(13, 'data.months');
        $response->assertJsonPath('data.months.5', ['month' => 6, 'is_leap_month' => true, 'name' => 'Adar I', 'days' => 30]);
    }

    #[Test]
    public function it_refuses_a_year_the_calendar_does_not_cover(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', '/api/v1/calendars/chinese/years/1500')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['year' => 'This calendar covers 1901 to 2099 only.']);
    }

    #[Test]
    public function it_answers_not_found_for_a_calendar_it_does_not_know(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', '/api/v1/calendars/mayan/years/2026')->assertNotFound();
    }

    #[Test]
    public function it_answers_not_found_for_a_year_longer_than_five_digits(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', '/api/v1/calendars/hebrew/years/99999999999999999999999')->assertNotFound();
    }

    #[Test]
    public function it_refuses_a_five_digit_year_the_calendar_does_not_cover(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', '/api/v1/calendars/hebrew/years/99999')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['year']);
    }
}
