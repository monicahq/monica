<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Auth;

use App\Models\User;
use App\Notifications\PasswordResetRequested;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PasswordResetLinkControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_the_page_that_asks_for_a_reset_link(): void
    {
        $response = $this->get(route('auth.password.new'));

        $response->assertStatus(200);
    }

    #[Test]
    public function it_sends_a_reset_link(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $response = $this->from(route('auth.password.new'))
            ->post(route('auth.password.create'), ['email' => 'michael.scott@dundermifflin.com']);

        $response->assertRedirect(route('auth.password.new'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => 'michael.scott@dundermifflin.com',
        ]);

        Notification::assertSentTo($user, PasswordResetRequested::class);
    }

    #[Test]
    public function it_sends_a_reset_link_to_an_address_typed_with_capitals(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $this->from(route('auth.password.new'))
            ->post(route('auth.password.create'), ['email' => 'Michael.Scott@DunderMifflin.com']);

        Notification::assertSentTo($user, PasswordResetRequested::class);
    }

    #[Test]
    public function it_stops_taking_requests_after_six_in_a_minute(): void
    {
        Notification::fake();

        for ($i = 0; $i < 6; $i++) {
            $this->post(route('auth.password.create'), ['email' => 'michael.scott@dundermifflin.com']);
        }

        $this->post(route('auth.password.create'), ['email' => 'michael.scott@dundermifflin.com'])->assertTooManyRequests();
    }

    #[Test]
    public function it_says_the_same_thing_when_a_link_was_just_sent(): void
    {
        Notification::fake();

        User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $this->from(route('auth.password.new'))
            ->post(route('auth.password.create'), ['email' => 'michael.scott@dundermifflin.com']);

        $throttledResponse = $this->from(route('auth.password.new'))
            ->post(route('auth.password.create'), ['email' => 'michael.scott@dundermifflin.com']);

        $throttledResponse->assertRedirect(route('auth.password.new'));
        $throttledResponse->assertSessionHasNoErrors();
        $throttledResponse->assertSessionMissing('_old_input');
        $throttledStatus = session('status');

        $this->from(route('auth.password.new'))
            ->post(route('auth.password.create'), ['email' => 'toby.flenderson@dundermifflin.com']);

        $this->assertNotNull($throttledStatus);
        $this->assertSame(session('status'), $throttledStatus);
    }

    #[Test]
    public function it_says_the_same_thing_when_the_address_has_no_account(): void
    {
        Notification::fake();

        $response = $this->from(route('auth.password.new'))
            ->post(route('auth.password.create'), ['email' => 'nobody@dundermifflin.com']);

        $response->assertRedirect(route('auth.password.new'));
        $response->assertSessionHas('status');
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    #[Test]
    public function it_refuses_something_that_is_not_an_address(): void
    {
        $response = $this->post(route('auth.password.create'), ['email' => 'that is not an email']);

        $response->assertSessionHasErrors('email');
    }

    #[Test]
    public function it_shows_the_human_check_when_it_is_turned_on(): void
    {
        config(['turnstile.enabled' => true]);
        config(['turnstile.site_key' => 'the-key-of-the-one-with-the-widget']);

        $this->get(route('auth.password.new'))
            ->assertOk()
            ->assertSee('the-key-of-the-one-with-the-widget');
    }

    #[Test]
    public function it_sends_no_reset_link_without_a_human_check(): void
    {
        Notification::fake();
        Http::fake();
        config(['turnstile.enabled' => true]);

        User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $response = $this->post(route('auth.password.create'), ['email' => 'michael.scott@dundermifflin.com']);

        $response->assertSessionHasErrors('cf-turnstile-response');
        Notification::assertNothingSent();
    }

    #[Test]
    public function it_sends_a_reset_link_when_cloudflare_accepts_the_human_check(): void
    {
        Notification::fake();
        Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);
        config(['turnstile.enabled' => true]);

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $response = $this->post(route('auth.password.create'), [
            'email' => 'michael.scott@dundermifflin.com',
            'cf-turnstile-response' => 'a-token-cloudflare-likes',
        ]);

        $response->assertSessionHasNoErrors();
        Notification::assertSentTo($user, PasswordResetRequested::class);
    }
}
