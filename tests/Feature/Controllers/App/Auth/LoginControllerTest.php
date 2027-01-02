<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LoginControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_the_sign_in_page(): void
    {
        $response = $this->get(route('auth.login.new'));

        $response->assertStatus(200);
    }

    #[Test]
    public function it_signs_a_user_in(): void
    {
        Queue::fake();

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $response = $this->post(route('auth.login.create'), [
            'email' => 'michael.scott@dundermifflin.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home.index'));
        $this->assertAuthenticatedAs($user);
    }

    #[Test]
    public function it_refuses_a_wrong_password(): void
    {
        Queue::fake();

        User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $response = $this->post(route('auth.login.create'), [
            'email' => 'michael.scott@dundermifflin.com',
            'password' => 'thatswhatshesaid',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    #[Test]
    public function it_sends_somebody_who_uses_two_factor_to_the_challenge(): void
    {
        Queue::fake();

        $user = User::factory()->twoFactor()->create(['email' => 'michael.scott@dundermifflin.com']);

        $response = $this->post(route('auth.login.create'), [
            'email' => 'michael.scott@dundermifflin.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('auth.twoFactor.new'));
        $response->assertSessionHas('twoFactor.user.id', $user->id);

        $this->assertGuest();
    }

    #[Test]
    public function it_forgets_a_passwordless_sign_in_left_unfinished_before_the_password(): void
    {
        Queue::fake();

        User::factory()->twoFactor()->create(['email' => 'michael.scott@dundermifflin.com']);

        $response = $this->withSession(['twoFactor.signInMethod' => 'email_link'])
            ->post(route('auth.login.create'), [
                'email' => 'michael.scott@dundermifflin.com',
                'password' => 'password',
            ]);

        $response->assertSessionMissing('twoFactor.signInMethod');
    }

    #[Test]
    public function it_shows_the_human_check_when_it_is_turned_on(): void
    {
        config(['turnstile.enabled' => true]);
        config(['turnstile.site_key' => 'the-key-of-the-one-with-the-widget']);

        $this->get(route('auth.login.new'))
            ->assertOk()
            ->assertSee('cf-turnstile')
            ->assertSee('the-key-of-the-one-with-the-widget');
    }

    #[Test]
    public function it_refuses_a_sign_in_without_a_human_check(): void
    {
        config(['turnstile.enabled' => true]);
        Http::fake();

        User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $response = $this->post(route('auth.login.create'), [
            'email' => 'michael.scott@dundermifflin.com',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('cf-turnstile-response');
        $this->assertGuest();
    }

    #[Test]
    public function it_signs_a_user_in_when_cloudflare_accepts_the_human_check(): void
    {
        Queue::fake();
        config(['turnstile.enabled' => true]);
        Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $response = $this->post(route('auth.login.create'), [
            'email' => 'michael.scott@dundermifflin.com',
            'password' => 'password',
            'cf-turnstile-response' => 'a-token-cloudflare-likes',
        ]);

        $response->assertRedirect(route('home.index'));
        $this->assertAuthenticatedAs($user);
    }

    #[Test]
    public function it_refuses_the_sign_in_when_cloudflare_rejects_the_human_check(): void
    {
        config(['turnstile.enabled' => true]);
        Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => false])]);

        User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $response = $this->post(route('auth.login.create'), [
            'email' => 'michael.scott@dundermifflin.com',
            'password' => 'password',
            'cf-turnstile-response' => 'a-token-that-was-already-used',
        ]);

        $response->assertSessionHasErrors('cf-turnstile-response');
        $this->assertGuest();
    }

    #[Test]
    public function it_signs_a_user_out(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('auth.login.destroy'));

        $response->assertRedirect(route('home.index'));
        $this->assertGuest();
    }

    #[Test]
    public function it_keeps_somebody_who_is_signed_in_away_from_the_sign_in_page(): void
    {
        $response = $this->actingAs(User::factory()->create())->get(route('auth.login.new'));

        $response->assertRedirect(route('home.index'));
    }

    #[Test]
    public function it_sends_somebody_who_tapped_sign_up_in_the_app_to_the_registration_page(): void
    {
        config(['monica.registration_enabled' => true]);

        $this->withSession(['url.intended' => $this->authorizationAsking('consent create')])
            ->get(route('auth.login.new'))
            ->assertRedirect(route('auth.register.new'));
    }

    #[Test]
    public function it_shows_the_sign_in_page_to_somebody_who_comes_back_from_the_registration_page(): void
    {
        config(['monica.registration_enabled' => true]);

        $this->withSession(['url.intended' => $this->authorizationAsking('consent create')])
            ->get(route('auth.login.new'))
            ->assertRedirect(route('auth.register.new'));

        $this->get(route('auth.login.new'))->assertOk();
    }

    #[Test]
    public function it_recognises_the_tap_on_sign_up_whatever_the_address_the_request_reached(): void
    {
        config(['monica.registration_enabled' => true]);

        $intended = 'http://monica.internal/oauth/authorize?'.http_build_query(['client_id' => 'mobile', 'prompt' => 'consent create']);

        $this->withSession(['url.intended' => $intended])
            ->get(route('auth.login.new'))
            ->assertRedirect(route('auth.register.new'));
    }

    #[Test]
    public function it_says_so_when_the_instance_does_not_accept_new_accounts(): void
    {
        config(['monica.registration_enabled' => false]);

        $this->withSession(['url.intended' => $this->authorizationAsking('consent create')])
            ->get(route('auth.login.new'))
            ->assertOk()
            ->assertSee('This instance does not accept new accounts.');
    }

    #[Test]
    public function it_shows_the_sign_in_page_to_somebody_who_tapped_log_in_in_the_app(): void
    {
        $this->withSession(['url.intended' => $this->authorizationAsking('consent')])
            ->get(route('auth.login.new'))
            ->assertOk();
    }

    private function authorizationAsking(string $prompt): string
    {
        return route('passport.authorizations.authorize').'?'.http_build_query(['client_id' => 'mobile', 'prompt' => $prompt]);
    }
}
