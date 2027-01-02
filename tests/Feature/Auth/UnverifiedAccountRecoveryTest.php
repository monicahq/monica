<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Auth;

use App\Models\MagicLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UnverifiedAccountRecoveryTest extends TestCase
{
    use RefreshDatabase;

    private const string FIRST_PHRASE = 'Dwight-registered-1st!';

    private const string SECOND_PHRASE = 'Pam-took-it-back-2nd!';

    #[Test]
    public function an_api_key_issued_before_the_address_was_confirmed_stops_working_after_a_password_reset(): void
    {
        $key = $this->registerWithTheAddressOfPam();
        $pam = User::query()->sole();

        $this->post(route('auth.password.update'), [
            'token' => Password::createToken($pam),
            'email' => $pam->email,
            'password' => self::SECOND_PHRASE,
            'password_confirmation' => self::SECOND_PHRASE,
        ])->assertRedirect(route('auth.login.new'));
        $this->confirmTheAddressOf($pam);

        $this->withToken($key)->getJson('/api/v1/me')->assertUnauthorized();
    }

    #[Test]
    public function nothing_set_before_the_address_was_confirmed_works_after_a_sign_in_link(): void
    {
        $key = $this->registerWithTheAddressOfPam();
        $pam = User::query()->sole();
        $token = Str::random(64);
        MagicLink::factory()->create(['user_id' => $pam->id, 'token' => hash('sha256', $token)]);

        $this->get(URL::temporarySignedRoute('auth.magicLink.show', now()->addMinutes(5), ['token' => $token]))
            ->assertRedirect(route('home.index'));
        $this->assertAuthenticatedAs($pam);
        $this->confirmTheAddressOf($pam);

        $this->withToken($key)->getJson('/api/v1/me')->assertUnauthorized();
        $this->postJson('/api/v1/login', ['email' => $pam->email, 'password' => self::FIRST_PHRASE])->assertUnauthorized();
    }

    #[Test]
    public function an_api_key_keeps_working_when_its_owner_confirms_the_address(): void
    {
        $key = $this->registerWithTheAddressOfPam();

        $this->confirmTheAddressOf(User::query()->sole());

        $this->withToken($key)->getJson('/api/v1/me')->assertOk();
    }

    private function registerWithTheAddressOfPam(): string
    {
        Queue::fake();
        Notification::fake();

        $key = $this->postJson('/api/v1/register', [
            'first_name' => 'Dwight',
            'last_name' => 'Schrute',
            'email' => 'pam.beesly@dundermifflin.com',
            'password' => self::FIRST_PHRASE,
            'password_confirmation' => self::FIRST_PHRASE,
            'terms' => true,
        ])->assertCreated()->json('token');

        $this->withToken($key)->getJson('/api/v1/me')->assertOk();
        $this->withoutToken();
        Auth::forgetGuards();
        Auth::shouldUse('web');

        return $key;
    }

    private function confirmTheAddressOf(User $user): void
    {
        $this->actingAs($user->refresh())->get(URL::temporarySignedRoute('auth.verification.verify', now()->addHour(), [
            'id' => $user->id,
            'hash' => hash('sha256', $user->email),
        ]))->assertRedirect();

        $this->assertTrue($user->refresh()->hasVerifiedEmail());

        $this->flushSession();
        Auth::forgetGuards();
        Auth::shouldUse('web');
    }
}
