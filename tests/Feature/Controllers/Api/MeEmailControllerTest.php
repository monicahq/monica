<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\User;
use App\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MeEmailControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_changes_the_address_and_asks_to_confirm_the_new_one(): void
    {
        Queue::fake();
        Notification::fake();
        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', '/api/v1/me/email', [
            'email' => 'prison.mike@dundermifflin.com',
            'password' => 'password',
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.type', 'user');
        $response->assertJsonPath('data.attributes.email', 'prison.mike@dundermifflin.com');
        $response->assertJsonPath('data.attributes.email_verified', false);

        $this->assertSame('prison.mike@dundermifflin.com', $user->refresh()->email);
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    #[Test]
    public function it_refuses_the_wrong_password(): void
    {
        Queue::fake();
        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', '/api/v1/me/email', [
            'email' => 'prison.mike@dundermifflin.com',
            'password' => 'threat-level-midnight',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['password' => 'That is not the right password.']);
        $response->assertJsonMissingValidationErrors(['email']);
        $this->assertSame('michael.scott@dundermifflin.com', $user->refresh()->email);
    }

    #[Test]
    public function it_refuses_a_missing_password(): void
    {
        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', '/api/v1/me/email', [
            'email' => 'prison.mike@dundermifflin.com',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['password']);
        $this->assertSame('michael.scott@dundermifflin.com', $user->refresh()->email);
    }

    #[Test]
    public function it_sends_an_account_without_a_password_to_the_web(): void
    {
        $user = User::factory()->singleSignOn()->create(['email' => 'michael.scott@dundermifflin.com']);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', '/api/v1/me/email', [
            'email' => 'prison.mike@dundermifflin.com',
            'password' => 'password',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['password' => 'Your account has no password. Do this from Monica on the web, where you can confirm it is you with a passkey.']);
        $this->assertSame('michael.scott@dundermifflin.com', $user->refresh()->email);
    }

    #[Test]
    public function it_refuses_an_invalid_address(): void
    {
        Queue::fake();
        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', '/api/v1/me/email', [
            'email' => 'Prison Mike',
            'password' => 'password',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
        $this->assertSame('michael.scott@dundermifflin.com', $user->refresh()->email);
    }

    #[Test]
    public function it_refuses_an_address_without_a_domain_extension(): void
    {
        Queue::fake();
        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', '/api/v1/me/email', [
            'email' => 'jim.halpert@dundermifflin',
            'password' => 'password',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
        $this->assertSame('michael.scott@dundermifflin.com', $user->refresh()->email);
    }

    #[Test]
    public function it_refuses_an_address_another_user_already_signs_in_with(): void
    {
        Queue::fake();
        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);
        User::factory()->create(['email' => 'oscar.martinez@dundermifflin.com']);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', '/api/v1/me/email', [
            'email' => 'oscar.martinez@dundermifflin.com',
            'password' => 'password',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
        $this->assertSame('michael.scott@dundermifflin.com', $user->refresh()->email);
    }

    #[Test]
    public function it_stops_answering_after_five_attempts_in_a_minute(): void
    {
        Queue::fake();
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->json('PUT', '/api/v1/me/email', [
                'email' => 'prison.mike@dundermifflin.com',
                'password' => 'threat-level-midnight',
            ])->assertUnprocessable();
        }

        $this->json('PUT', '/api/v1/me/email', [
            'email' => 'prison.mike@dundermifflin.com',
            'password' => 'password',
        ])->assertTooManyRequests();
    }
}
