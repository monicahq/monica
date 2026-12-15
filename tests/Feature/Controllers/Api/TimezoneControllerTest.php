<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Helpers\TimezoneCatalogue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TimezoneControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int|string, mixed> */
    private array $jsonStructure = ['timezone', 'city', 'country'];

    #[Test]
    public function it_lists_the_zones_of_the_search_with_their_city_and_country(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->json('GET', '/api/v1/timezones', [], ['Accept-Language' => 'en']);

        $response->assertOk();
        $response->assertJsonStructure(['data' => ['*' => $this->jsonStructure]]);
        $response->assertJsonCount(count(TimezoneCatalogue::all('en')), 'data');
        $response->assertJsonFragment(['timezone' => 'Europe/Lisbon', 'city' => 'Lisbon', 'country' => 'Portugal']);
        $this->assertArrayNotHasKey('latitude', $response->json('data.0'));
    }

    #[Test]
    public function it_writes_the_countries_in_the_language_of_the_request(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->json('GET', '/api/v1/timezones', [], ['Accept-Language' => 'fr']);

        $response->assertJsonFragment(['timezone' => 'Europe/Berlin', 'city' => 'Berlin', 'country' => 'Allemagne']);
    }

    #[Test]
    public function every_zone_listed_is_one_the_time_zone_endpoint_accepts(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $zones = collect($this->json('GET', '/api/v1/timezones')->json('data'))->pluck('timezone');

        $validator = validator(['zones' => $zones->all()], ['zones.*' => ['timezone:all']]);
        $this->assertFalse($validator->fails());
    }

    #[Test]
    public function it_answers_a_visitor_with_unauthorized(): void
    {
        $this->json('GET', '/api/v1/timezones')->assertUnauthorized();
    }
}
