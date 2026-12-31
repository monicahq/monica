<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\AttemptLogin;
use App\Enums\MeasurementEnum;
use App\Enums\SsoProviderEnum;
use App\Enums\UserActionEnum;
use App\Helpers\Measurement;
use App\Jobs\CheckLastLogin;
use App\Jobs\LogUserAction;
use App\Models\ProviderConnection;
use App\Models\User;
use App\Notifications\LoginFailed;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Attempting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AttemptLoginTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_signs_a_user_in(): void
    {
        Queue::fake();
        Notification::fake();

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $result = new AttemptLogin(
            email: 'michael.scott@dundermifflin.com',
            password: 'password',
            ip: '10.0.0.1',
        )->execute();

        $this->assertInstanceOf(User::class, $result);
        $this->assertEquals($user->id, $result->id);
        $this->assertAuthenticatedAs($user);
        $this->assertInstanceOf(CarbonImmutable::class, $user->refresh()->last_login_at);
        $this->assertSame([['measurement' => MeasurementEnum::SignIn, 'attributes' => ['method' => 'password', 'outcome' => 'accepted']]], Measurement::counted(MeasurementEnum::SignIn));

        Queue::assertPushedOn(
            queue: 'low',
            job: CheckLastLogin::class,
            callback: fn (CheckLastLogin $job): bool => $job->user->id === $user->id && $job->ip === '10.0.0.1',
        );

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::UserLogin,
        );
    }

    #[Test]
    public function it_matches_the_address_whatever_the_casing(): void
    {
        Queue::fake();
        Notification::fake();

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        new AttemptLogin(
            email: 'Michael.Scott@DunderMifflin.com',
            password: 'password',
        )->execute();

        $this->assertAuthenticatedAs($user);
    }

    #[Test]
    public function it_refuses_a_wrong_password_and_warns_the_owner(): void
    {
        Queue::fake();
        Notification::fake();

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        try {
            new AttemptLogin(
                email: 'michael.scott@dundermifflin.com',
                password: 'thatswhatshesaid',
            )->execute();

            $this->fail('The action should have refused.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('email', $exception->errors());
        }

        $this->assertGuest();
        $this->assertSame([['measurement' => MeasurementEnum::SignIn, 'attributes' => ['method' => 'password', 'outcome' => 'refused']]], Measurement::counted(MeasurementEnum::SignIn));

        Notification::assertSentTo(
            $user,
            LoginFailed::class,
            fn (LoginFailed $notification): bool => $notification->queue === 'high',
        );
    }

    #[Test]
    public function it_says_nothing_about_an_address_that_has_no_account(): void
    {
        Queue::fake();
        Notification::fake();

        $this->expectException(ValidationException::class);

        try {
            new AttemptLogin(
                email: 'nobody@dundermifflin.com',
                password: 'password',
            )->execute();
        } finally {
            Notification::assertNothingSent();
        }
    }

    #[Test]
    public function it_refuses_a_suspended_user(): void
    {
        Queue::fake();
        Notification::fake();

        $user = User::factory()->inactive()->create(['email' => 'michael.scott@dundermifflin.com']);

        $this->expectException(ValidationException::class);

        try {
            new AttemptLogin(
                email: 'michael.scott@dundermifflin.com',
                password: 'password',
            )->execute();
        } finally {
            $this->assertGuest();
            Notification::assertSentTo($user, LoginFailed::class);
        }
    }

    #[Test]
    public function it_refuses_somebody_who_signs_in_through_single_sign_on(): void
    {
        Queue::fake();
        Notification::fake();

        User::factory()->singleSignOn()->create(['email' => 'michael.scott@dundermifflin.com']);

        $this->expectException(ValidationException::class);

        try {
            new AttemptLogin(
                email: 'michael.scott@dundermifflin.com',
                password: 'password',
            )->execute();
        } finally {
            $this->assertGuest();
        }
    }

    #[Test]
    public function it_stops_trying_after_five_failures(): void
    {
        Queue::fake();
        Notification::fake();

        User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            try {
                new AttemptLogin(
                    email: 'michael.scott@dundermifflin.com',
                    password: 'wrong',
                    ip: '10.0.0.1',
                )->execute();
            } catch (ValidationException) {
            }
        }

        try {
            new AttemptLogin(
                email: 'michael.scott@dundermifflin.com',
                password: 'password',
                ip: '10.0.0.1',
            )->execute();

            $this->fail('The action should have been rate limited.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('email', $exception->errors());
        }

        $this->assertGuest();
        $this->assertSame(array_fill(0, 6, ['measurement' => MeasurementEnum::SignIn, 'attributes' => ['method' => 'password', 'outcome' => 'refused']]), Measurement::counted(MeasurementEnum::SignIn));
    }

    #[Test]
    public function it_leaves_the_count_of_a_sign_in_to_the_second_factor(): void
    {
        Queue::fake();
        Notification::fake();

        User::factory()->twoFactor()->create(['email' => 'michael.scott@dundermifflin.com']);

        new AttemptLogin(
            email: 'michael.scott@dundermifflin.com',
            password: 'password',
        )->execute();

        $this->assertSame([], Measurement::counted(MeasurementEnum::SignIn));
    }

    #[Test]
    public function it_forgets_the_failures_once_somebody_gets_in(): void
    {
        Queue::fake();
        Notification::fake();

        User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        try {
            new AttemptLogin(
                email: 'michael.scott@dundermifflin.com',
                password: 'wrong',
                ip: '10.0.0.1',
            )->execute();
        } catch (ValidationException) {
        }

        new AttemptLogin(
            email: 'michael.scott@dundermifflin.com',
            password: 'password',
            ip: '10.0.0.1',
        )->execute();

        $this->assertEquals(0, RateLimiter::attempts('michael.scott@dundermifflin.com|10.0.0.1'));
    }

    #[Test]
    public function it_writes_a_remember_token_when_asked_to(): void
    {
        Queue::fake();
        Notification::fake();

        User::factory()->create([
            'email' => 'michael.scott@dundermifflin.com',
            'remember_token' => null,
        ]);

        $user = new AttemptLogin(
            email: 'michael.scott@dundermifflin.com',
            password: 'password',
            remember: true,
        )->execute();

        $this->assertNotNull($user->refresh()->remember_token);
    }

    #[Test]
    public function it_checks_the_credentials_without_starting_a_session(): void
    {
        Queue::fake();
        Notification::fake();

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $result = new AttemptLogin(
            email: 'michael.scott@dundermifflin.com',
            password: 'password',
            ip: '10.0.0.1',
            stateless: true,
        )->execute();

        $this->assertInstanceOf(User::class, $result);
        $this->assertEquals($user->id, $result->id);
        $this->assertGuest();
        $this->assertInstanceOf(CarbonImmutable::class, $user->refresh()->last_login_at);

        Queue::assertPushedOn(
            queue: 'low',
            job: CheckLastLogin::class,
            callback: fn (CheckLastLogin $job): bool => $job->user->id === $user->id && $job->ip === '10.0.0.1',
        );

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::UserLogin,
        );
    }

    #[Test]
    public function it_refuses_a_wrong_password_without_a_session_and_warns_the_owner(): void
    {
        Queue::fake();
        Notification::fake();

        $user = User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $this->expectException(ValidationException::class);

        try {
            new AttemptLogin(
                email: 'michael.scott@dundermifflin.com',
                password: 'wrong-password',
                stateless: true,
            )->execute();
        } finally {
            $this->assertGuest();
            Notification::assertSentTo($user, LoginFailed::class);
        }
    }

    #[Test]
    public function it_refuses_an_account_that_gave_its_password_up(): void
    {
        Queue::fake();
        Notification::fake();

        User::factory()->create([
            'email' => 'michael.scott@dundermifflin.com',
            'password' => null,
        ]);

        try {
            new AttemptLogin(
                email: 'michael.scott@dundermifflin.com',
                password: 'password',
                ip: '10.0.0.1',
            )->execute();
            $this->fail('A passwordless account should not be signed in with a password.');
        } catch (ValidationException) {
        }

        $this->assertGuest();
    }

    #[Test]
    public function it_signs_in_a_password_holder_who_has_since_connected_a_provider(): void
    {
        Queue::fake();

        $user = User::factory()->has(ProviderConnection::factory()->state(['provider' => SsoProviderEnum::GitHub, 'sso_id' => '108120124']))->create([
            'email' => 'michael.scott@dundermifflin.com',
        ]);

        $signedIn = new AttemptLogin(
            email: 'michael.scott@dundermifflin.com',
            password: 'password',
        )->execute();

        $this->assertTrue($signedIn->is($user));
        $this->assertTrue($signedIn->usesSingleSignOn());
    }

    #[Test]
    public function it_refuses_somebody_who_signed_up_through_a_provider_and_never_had_a_password(): void
    {
        Queue::fake();

        User::factory()->singleSignOn()->create(['email' => 'michael.scott@dundermifflin.com']);

        $this->expectException(ValidationException::class);

        new AttemptLogin(
            email: 'michael.scott@dundermifflin.com',
            password: 'password',
        )->execute();
    }

    #[Test]
    public function it_counts_the_attempt_before_checking_the_password(): void
    {
        Queue::fake();
        Notification::fake();

        User::factory()->create(['email' => 'michael.scott@dundermifflin.com']);

        $attemptsWhileChecking = null;

        Event::listen(Attempting::class, function () use (&$attemptsWhileChecking): void {
            $attemptsWhileChecking = RateLimiter::attempts('michael.scott@dundermifflin.com|10.0.0.1');
        });

        try {
            new AttemptLogin(
                email: 'michael.scott@dundermifflin.com',
                password: 'wrong',
                ip: '10.0.0.1',
            )->execute();
        } catch (ValidationException) {
        }

        $this->assertSame(1, $attemptsWhileChecking);
        $this->assertSame(1, RateLimiter::attempts('michael.scott@dundermifflin.com|10.0.0.1'));
    }
}
