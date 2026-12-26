<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Dav;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_refuses_a_device_past_sixty_requests_a_minute_and_still_answers_the_api(): void
    {
        config(['monica.self_hosted' => false]);
        $user = User::factory()->create();
        $key = $user->createToken('Dwight’s phone')->plainTextToken;

        foreach (range(1, 60) as $ignored) {
            $this->synchronise($user, $key)->assertStatus(207);
        }

        $this->synchronise($user, $key)->assertTooManyRequests();

        $this->withToken($key)->getJson('/api/v1/me')->assertOk();
    }

    #[Test]
    public function it_applies_no_limit_on_a_self_hosted_instance(): void
    {
        config(['monica.self_hosted' => true]);
        $user = User::factory()->create();
        $key = $user->createToken('Dwight’s phone')->plainTextToken;

        foreach (range(1, 61) as $ignored) {
            $this->synchronise($user, $key)->assertStatus(207);
        }
    }

    private function synchronise(User $user, string $key): TestResponse
    {
        return $this->call('PROPFIND', 'dav/', server: [
            'PHP_AUTH_USER' => $user->email,
            'PHP_AUTH_PW' => $key,
        ]);
    }
}
