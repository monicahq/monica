<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Auth;

use App\Models\MagicLink;
use App\Models\User;
use App\Notifications\MagicLinkCreated;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MagicLinkControllerTest extends TestCase
{
    use RefreshDatabase;

    private const string TOKEN = 'aaaabbbbccccddddeeeeffffgggghhhhiiiijjjjkkkkllllmmmmnnnnoooopppp';

    private const string SESSION_TOKEN = 'a-token-a-browser-would-have-sent';

    #[Test]
    public function it_shows_the_page_that_asks_for_a_link(): void
    {
        $response = $this->get(route('auth.magicLink.new'));

        $response->assertStatus(200);
    }

    #[Test]
    public function it_stops_taking_requests_after_six_in_a_minute(): void
    {
        Notification::fake();

        for ($i = 0; $i < 6; $i++) {
            $this->post(route('auth.magicLink.create'), ['email' => 'michael.scott@dundermifflin.com']);
        }

        $this->post(route('auth.magicLink.create'), ['email' => 'michael.scott@dundermifflin.com'])->assertTooManyRequests();
    }

    #[Test]
    public function it_emails_a_link(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $response = $this->post(route('auth.magicLink.create'), [
            'email' => 'michael.scott@dundermifflin.com',
        ]);

        $response->assertStatus(200);

        Notification::assertSentTo(
            $user,
            MagicLinkCreated::class,
            fn (MagicLinkCreated $notification): bool => $notification->queue === 'high',
        );
    }

    #[Test]
    public function it_says_the_same_thing_when_the_address_has_no_account(): void
    {
        Notification::fake();

        $response = $this->post(route('auth.magicLink.create'), [
            'email' => 'nobody@dundermifflin.com',
        ]);

        $response->assertStatus(200);

        Notification::assertNothingSent();
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseMissing('users', ['email' => 'nobody@dundermifflin.com']);
    }

    #[Test]
    public function it_signs_a_user_in_through_the_link(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $link = $this->linkFor($user);

        $response = $this->get($this->signedUrlFor($link));

        $response->assertRedirect(route('home.index'));
        $response->assertCookie(Auth::guard('web')->getRecallerName());
        $this->assertAuthenticatedAs($user);
    }

    #[Test]
    public function it_does_not_remember_somebody_whose_link_was_asked_for_without_the_box(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $url = $this->signedUrlFor($this->linkFor($user), remember: false);

        $this->get($url)
            ->assertRedirect(route('home.index'))
            ->assertCookieMissing(Auth::guard('web')->getRecallerName());

        $this->assertAuthenticatedAs($user);
    }

    #[Test]
    public function it_carries_the_choice_to_the_challenge_of_somebody_who_uses_two_factor(): void
    {
        Queue::fake();

        $user = User::factory()->twoFactor()->create();
        $url = $this->signedUrlFor($this->linkFor($user), remember: false);

        $this->get($url)->assertSessionHas('twoFactor.remember', false);
    }

    #[Test]
    public function it_sends_the_choice_made_on_the_request_screen_with_the_link(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $this->post(route('auth.magicLink.create'), ['email' => 'michael.scott@dundermifflin.com']);
        Notification::assertSentTo($user, MagicLinkCreated::class, fn (MagicLinkCreated $n): bool => $n->remember === false);

        $this->post(route('auth.magicLink.create'), ['email' => 'michael.scott@dundermifflin.com', 'remember' => 'on']);
        Notification::assertSentTo($user, MagicLinkCreated::class, fn (MagicLinkCreated $n): bool => $n->remember === true);
    }

    #[Test]
    public function it_sends_somebody_who_uses_two_factor_to_the_challenge(): void
    {
        Queue::fake();

        $user = User::factory()->twoFactor()->create();
        $link = $this->linkFor($user);

        $response = $this->get($this->signedUrlFor($link));

        $response->assertRedirect(route('auth.twoFactor.new'));
        $response->assertSessionHas('twoFactor.user.id', $user->id);
        $response->assertSessionHas('twoFactor.signInMethod', 'email_link');
        $response->assertSessionHas('twoFactor.remember', true);
        $this->assertGuest();
    }

    #[Test]
    public function it_refuses_a_link_that_was_already_used(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $link = $this->linkFor($user);
        $url = $this->signedUrlFor($link);

        $this->get($url);

        $this->post(route('auth.login.destroy'));

        $response = $this->get($url);

        $response->assertRedirect(route('auth.magicLink.new'));
        $this->assertGuest();
    }

    #[Test]
    public function it_refuses_a_link_whose_signature_was_tampered_with(): void
    {
        Queue::fake();

        $link = $this->linkFor(User::factory()->create());

        $response = $this->get($this->signedUrlFor($link).'&intended=home');

        $response->assertForbidden();
        $this->assertGuest();
    }

    #[Test]
    public function it_refuses_a_disposable_address(): void
    {
        Notification::fake();

        $response = $this->post(route('auth.magicLink.create'), [
            'email' => 'michael.scott@mailinator.com',
        ]);

        $response->assertSessionHasErrors('email');
        Notification::assertNothingSent();
    }

    #[Test]
    public function it_works_in_production_on_any_host(): void
    {
        Notification::fake();

        $this->app['env'] = 'production';
        URL::forceRootUrl('https://monica.example.com');

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $this->get(route('auth.magicLink.new'))->assertStatus(200);

        $response = $this->withSession(['_token' => self::SESSION_TOKEN])
            ->post(route('auth.magicLink.create'), [
                '_token' => self::SESSION_TOKEN,
                'email' => 'michael.scott@dundermifflin.com',
            ]);

        $response->assertStatus(200);

        Notification::assertSentTo($user, MagicLinkCreated::class);
    }

    #[Test]
    public function it_answers_not_found_on_every_route_while_the_setting_is_off(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);
        $url = $this->signedUrlFor($this->linkFor($user));

        config()->set('monica.magic_link_enabled', false);

        $this->get(route('auth.magicLink.new'))->assertStatus(404);

        $this->post(route('auth.magicLink.create'), [
            'email' => 'michael.scott@dundermifflin.com',
        ])->assertStatus(404);

        $this->get($url)->assertStatus(404);

        Notification::assertNothingSent();
        $this->assertGuest();
    }

    private function linkFor(User $user, array $overrides = []): MagicLink
    {
        return MagicLink::factory()->create(array_merge([
            'user_id' => $user->id,
            'token' => hash('sha256', self::TOKEN),
        ], $overrides));
    }

    private function signedUrlFor(MagicLink $link, ?CarbonInterface $expiration = null, ?bool $remember = null): string
    {
        return URL::temporarySignedRoute(
            'auth.magicLink.show',
            $expiration ?? $link->expires_at,
            array_filter([
                'token' => self::TOKEN,
                'remember' => $remember === null ? null : (int) $remember,
            ], fn (mixed $value): bool => $value !== null),
        );
    }
}
