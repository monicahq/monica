<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Dav;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Env;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

final class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    #[TestWith([true])]
    #[TestWith([false])]
    public function it_refuses_a_device_past_the_limit_of_the_instance_and_still_answers_the_api(bool $isSelfHosted): void
    {
        config(['monica.self_hosted' => $isSelfHosted, 'monica.carddav_requests_per_minute' => 2]);
        $user = User::factory()->create();
        $key = $user->createToken('Dwight’s phone')->plainTextToken;

        $this->synchronise($user, $key)->assertStatus(207);
        $this->synchronise($user, $key)->assertStatus(207);
        $this->synchronise($user, $key)->assertTooManyRequests();

        $this->withToken($key)->getJson('/api/v1/me')->assertOk();
    }

    #[Test]
    public function it_allows_sixty_requests_a_minute_by_default(): void
    {
        $user = User::factory()->create();
        $key = $user->createToken('Dwight’s phone')->plainTextToken;

        $this->synchronise($user, $key)->assertHeader('X-RateLimit-Limit', '60');
    }

    #[Test]
    public function it_applies_no_limit_when_the_instance_sets_it_to_zero(): void
    {
        config(['monica.carddav_requests_per_minute' => 0]);
        $user = User::factory()->create();
        $key = $user->createToken('Dwight’s phone')->plainTextToken;

        $this->synchronise($user, $key)->assertStatus(207)->assertHeaderMissing('X-RateLimit-Limit');
    }

    #[Test]
    #[TestWith(['', 60])]
    #[TestWith(['sixty', 60])]
    #[TestWith(['-5', 60])]
    #[TestWith(['0', 0])]
    #[TestWith(['120', 120])]
    public function it_reads_the_limit_from_the_environment_and_replaces_an_invalid_one_by_the_default(string $value, int $expected): void
    {
        $previous = Env::get('MONICA_CARDDAV_REQUESTS_PER_MINUTE');
        Env::getRepository()->set('MONICA_CARDDAV_REQUESTS_PER_MINUTE', $value);

        try {
            $settings = require config_path('monica.php');
        } finally {
            $previous === null
                ? Env::getRepository()->clear('MONICA_CARDDAV_REQUESTS_PER_MINUTE')
                : Env::getRepository()->set('MONICA_CARDDAV_REQUESTS_PER_MINUTE', (string) $previous);
        }

        $this->assertSame($expected, $settings['carddav_requests_per_minute']);
    }

    private function synchronise(User $user, string $key): TestResponse
    {
        return $this->call('PROPFIND', 'dav/', server: [
            'PHP_AUTH_USER' => $user->email,
            'PHP_AUTH_PW' => $key,
        ]);
    }
}
