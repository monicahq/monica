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

final class CalendarOccurrenceControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_finds_a_first_occurrence_several_years_ahead(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', '/api/v1/calendars/chinese/occurrences?year=2030&month=1&day=1&from=2026-12-17&count=2')
            ->assertOk()
            ->assertJsonPath('data.occurrences', ['2030-02-03', '2031-01-23']);
    }

    #[Test]
    public function it_gives_the_next_days_a_date_falls_on(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->json('GET', '/api/v1/calendars/chinese/occurrences?month=1&day=15&from=2026-12-17&count=3');

        $response->assertOk();
        $response->assertJsonPath('data.gregorian_equivalent', null);
        $response->assertJsonPath('data.occurrences', ['2027-02-20', '2028-02-09', '2029-02-27']);
    }

    #[Test]
    public function it_gives_the_gregorian_equivalent_when_the_year_is_known(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', '/api/v1/calendars/hebrew/occurrences?year=5744&month=4&day=10&from=2026-12-01')
            ->assertOk()
            ->assertJsonPath('data.gregorian_equivalent', '1983-12-16')
            ->assertJsonPath('data.occurrences', ['2026-12-20']);
    }

    #[Test]
    public function it_refuses_a_leap_month_the_year_does_not_have(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', '/api/v1/calendars/chinese/occurrences?year=2027&month=6&day=1&is_leap_month=1')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['day' => 'This year has no leap month 6.']);
    }

    #[Test]
    public function it_refuses_a_count_above_ten(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', '/api/v1/calendars/persian/occurrences?month=1&day=1&count=11')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['count']);
    }
}
