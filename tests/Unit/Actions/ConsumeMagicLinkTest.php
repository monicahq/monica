<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\ConsumeMagicLink;
use App\Enums\MeasurementEnum;
use App\Enums\SignInMethodEnum;
use App\Helpers\Measurement;
use App\Jobs\CheckLastLogin;
use App\Models\MagicLink;
use App\Models\User;
use App\Notifications\NewLoginDetected;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ConsumeMagicLinkTest extends TestCase
{
    use RefreshDatabase;

    private const string TOKEN = 'aaaabbbbccccddddeeeeffffgggghhhhiiiijjjjkkkkllllmmmmnnnnoooopppp';

    private function linkFor(User $user, array $overrides = []): MagicLink
    {
        return MagicLink::factory()->create(array_merge([
            'user_id' => $user->id,
            'token' => hash('sha256', self::TOKEN),
        ], $overrides));
    }

    #[Test]
    public function it_signs_the_owner_of_the_link_in(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $link = $this->linkFor($user);

        $result = new ConsumeMagicLink(
            token: self::TOKEN,
            ip: '10.0.0.1',
        )->execute();

        $this->assertInstanceOf(User::class, $result);
        $this->assertEquals($user->id, $result->id);
        $this->assertInstanceOf(CarbonImmutable::class, $user->refresh()->last_login_at);
        $this->assertSame([['measurement' => MeasurementEnum::SignIn, 'attributes' => ['method' => 'email_link', 'outcome' => 'accepted']]], Measurement::counted(MeasurementEnum::SignIn));

        Queue::assertPushedOn(
            queue: 'low',
            job: CheckLastLogin::class,
            callback: fn (CheckLastLogin $job): bool => $job->ip === '10.0.0.1',
        );
    }

    #[Test]
    public function it_warns_the_user_that_somebody_got_in_without_a_password(): void
    {
        Queue::fake();
        Notification::fake();

        $user = User::factory()->create();
        $link = $this->linkFor($user);

        new ConsumeMagicLink(
            token: self::TOKEN,
            ip: '10.0.0.1',
        )->execute();

        Notification::assertSentTo(
            $user,
            NewLoginDetected::class,
            fn (NewLoginDetected $notification): bool => $notification->ip === '10.0.0.1'
                && $notification->method === SignInMethodEnum::EmailLink
                && $notification->queue === 'high',
        );
    }

    #[Test]
    public function it_waits_for_the_second_factor_before_warning_the_user(): void
    {
        Queue::fake();
        Notification::fake();

        $user = User::factory()->twoFactor()->create();
        $this->linkFor($user);

        new ConsumeMagicLink(
            token: self::TOKEN,
            ip: '10.0.0.1',
        )->execute();

        Notification::assertNothingSent();
        $this->assertSame([], Measurement::counted(MeasurementEnum::SignIn));
    }

    #[Test]
    public function it_burns_the_link_so_it_cannot_be_used_twice(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $link = $this->linkFor($user);

        new ConsumeMagicLink(token: self::TOKEN)->execute();

        $this->assertInstanceOf(CarbonImmutable::class, $link->refresh()->used_at);

        $this->expectException(ModelNotFoundException::class);

        new ConsumeMagicLink(token: self::TOKEN)->execute();
    }

    #[Test]
    public function it_refuses_a_link_that_ran_out_of_time(): void
    {
        Queue::fake();

        $this->linkFor(User::factory()->create(), ['expires_at' => now()->subMinute()]);

        $this->expectException(ModelNotFoundException::class);

        new ConsumeMagicLink(token: self::TOKEN)->execute();
    }

    #[Test]
    public function it_counts_a_refused_link(): void
    {
        Queue::fake();

        try {
            new ConsumeMagicLink(token: self::TOKEN)->execute();
        } catch (ModelNotFoundException) {
        }

        $this->assertSame([['measurement' => MeasurementEnum::SignIn, 'attributes' => ['method' => 'email_link', 'outcome' => 'refused']]], Measurement::counted(MeasurementEnum::SignIn));
    }

    #[Test]
    public function it_refuses_a_link_it_has_never_seen(): void
    {
        Queue::fake();

        $this->expectException(ModelNotFoundException::class);

        new ConsumeMagicLink(token: self::TOKEN)->execute();
    }

    #[Test]
    public function it_refuses_a_link_belonging_to_a_suspended_user(): void
    {
        Queue::fake();

        $this->linkFor(User::factory()->inactive()->create());

        $this->expectException(ModelNotFoundException::class);

        new ConsumeMagicLink(token: self::TOKEN)->execute();
    }

    #[Test]
    public function it_refuses_a_token_that_does_not_match_the_link_it_names(): void
    {
        Queue::fake();

        $this->linkFor(User::factory()->create());

        $this->expectException(ModelNotFoundException::class);

        new ConsumeMagicLink(token: 'somebody-elses-token')->execute();
    }

    #[Test]
    public function it_leaves_a_link_it_refused_usable_by_its_owner(): void
    {
        Queue::fake();

        $link = $this->linkFor(User::factory()->create());

        try {
            new ConsumeMagicLink(token: 'a-token-nobody-holds')->execute();
        } catch (ModelNotFoundException) {
        }

        $this->assertNull($link->refresh()->used_at);
    }

    #[Test]
    public function it_refuses_a_link_another_request_burned_after_it_was_checked(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $this->linkFor($user);

        MagicLink::retrieved(function (MagicLink $retrieved): void {
            MagicLink::query()->whereKey($retrieved->id)->update(['used_at' => now()]);
        });

        try {
            new ConsumeMagicLink(token: self::TOKEN)->execute();
            $this->fail('The link was spent twice.');
        } catch (ModelNotFoundException) {
        }

        $this->assertNull($user->refresh()->last_login_at);
        Queue::assertNotPushed(CheckLastLogin::class);
    }

    #[Test]
    public function it_keeps_the_credentials_of_somebody_who_confirmed_their_address(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $user->createToken('Dundie awards bot', ['*']);
        $hash = $user->password;
        $this->linkFor($user);

        new ConsumeMagicLink(token: self::TOKEN)->execute();

        $this->assertSame(1, $user->tokens()->count());
        $this->assertSame($hash, $user->refresh()->password);
    }

    #[Test]
    public function it_keeps_the_credentials_of_an_unconfirmed_address_while_a_second_factor_is_due(): void
    {
        Queue::fake();

        $user = User::factory()->unverified()->twoFactor()->create();
        $user->createToken('Dundie awards bot', ['*']);
        $hash = $user->password;
        $this->linkFor($user);

        new ConsumeMagicLink(token: self::TOKEN)->execute();

        $this->assertSame(1, $user->tokens()->count());
        $this->assertSame($hash, $user->refresh()->password);
    }

    #[Test]
    public function it_gives_no_password_to_an_unconfirmed_account_without_one(): void
    {
        Queue::fake();

        $user = User::factory()->unverified()->create(['password' => null]);
        $this->linkFor($user);

        new ConsumeMagicLink(token: self::TOKEN)->execute();

        $this->assertNull($user->refresh()->password);
    }
}
