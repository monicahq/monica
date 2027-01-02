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

final class CalendarControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_every_calendar_with_the_years_it_covers(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->json('GET', '/api/v1/calendars');

        $response->assertOk();
        $response->assertJsonCount(7, 'data');
        $response->assertJsonPath('data.1', [
            'id' => 'chinese',
            'name' => 'Chinese calendar',
            'supported_from' => 1901,
            'supported_to' => 2099,
            'has_leap_months' => true,
        ]);
    }
}
