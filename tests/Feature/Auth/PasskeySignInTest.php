<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Auth;

use App\Models\Passkey;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\Testing\TestResponse;
use ParagonIE\ConstantTime\Base64UrlSafe;
use PHPUnit\Framework\Attributes\Test;
use PragmaRX\Google2FA\Google2FA;
use Tests\Fixtures\WebAuthn\SoftwareAuthenticator;
use Tests\TestCase;

final class PasskeySignInTest extends TestCase
{
    use RefreshDatabase;

    /** @return TestResponse<JsonResponse> */
    private function signInWithPasskey(User $user, bool $remember): TestResponse
    {
        Notification::fake();
        URL::forceScheme('https');

        $authenticator = new SoftwareAuthenticator;
        Passkey::factory()->create([
            'user_id' => $user->id,
            'credential_id' => $authenticator->credentialId(),
            'credential' => $authenticator->credentialRecord(),
        ]);

        $challenge = $this->getJson(route('passkey.login-options'))->json('options.challenge');

        $response = $this->postJson(route('passkey.login'), [
            'credential' => $authenticator->answer(Base64UrlSafe::decodeNoPadding($challenge), verifiesItsOwner: true),
            'remember' => $remember,
        ]);

        $response->assertOk();
        $this->assertAuthenticatedAs($user);

        return $response;
    }

    #[Test]
    public function it_remembers_somebody_who_ticked_the_box(): void
    {
        $this->signInWithPasskey(User::factory()->create(), remember: true)->assertCookie(Auth::guard('web')->getRecallerName());
    }

    #[Test]
    public function it_does_not_remember_somebody_who_left_the_box_empty(): void
    {
        $this->signInWithPasskey(User::factory()->create(), remember: false)->assertCookieMissing(Auth::guard('web')->getRecallerName());
    }

    #[Test]
    public function it_still_remembers_the_passkey_browser_after_two_factor_sign_in_elsewhere(): void
    {
        $otp = new Google2FA;
        $secret = $otp->generateSecretKey();
        $user = User::factory()->twoFactor($secret)->create();
        $name = Auth::guard('web')->getRecallerName();
        $cookie = $this->signInWithPasskey($user, remember: true)->getCookie($name);
        $this->assertInstanceOf(\Symfony\Component\HttpFoundation\Cookie::class, $cookie);

        // A second browser signs in with a password and a code.
        $this->flushSession();
        Auth::forgetGuards();
        Cookie::flushQueuedCookies();
        $this->post(route('auth.login.create'), [
            'email' => $user->email,
            'password' => 'password',
            'remember' => '1',
        ])->assertRedirect(route('auth.twoFactor.new'))->assertCookieMissing($name);
        $this->assertGuest();

        Auth::forgetGuards();
        $this->post(route('auth.twoFactor.create'), [
            'code' => $otp->getCurrentOtp($secret),
        ])->assertRedirect(route('home.index'))->assertCookie($name);
        $this->assertAuthenticatedAs($user);

        // The first browser returns with only its original remember cookie.
        $this->flushSession();
        Auth::forgetGuards();
        Cookie::flushQueuedCookies();
        $this->withCookie($name, $cookie->getValue())->get(route('vaults.index'))->assertOk();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Auth::guard('web')->viaRemember());
    }
}
