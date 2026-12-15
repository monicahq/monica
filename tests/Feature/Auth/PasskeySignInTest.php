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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\Testing\TestResponse;
use ParagonIE\ConstantTime\Base64UrlSafe;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\WebAuthn\SoftwareAuthenticator;
use Tests\TestCase;

class PasskeySignInTest extends TestCase
{
    use RefreshDatabase;

    private function signInWithPasskey(bool $remember): TestResponse
    {
        Notification::fake();
        URL::forceScheme('https');

        $user = User::factory()->create();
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
        $this->signInWithPasskey(remember: true)->assertCookie(Auth::guard('web')->getRecallerName());
    }

    #[Test]
    public function it_does_not_remember_somebody_who_left_the_box_empty(): void
    {
        $this->signInWithPasskey(remember: false)->assertCookieMissing(Auth::guard('web')->getRecallerName());
    }
}
