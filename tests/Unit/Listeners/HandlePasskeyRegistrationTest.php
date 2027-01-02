<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Listeners;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Listeners\HandlePasskeyRegistration;
use App\Models\Passkey;
use App\Models\User;
use App\Notifications\PasskeyAdded;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Laravel\Passkeys\Events\PasskeyRegistered;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class HandlePasskeyRegistrationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_writes_the_addition_down_naming_the_passkey(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $passkey = Passkey::factory()->create(['user_id' => $user->id, 'name' => 'Yubikey in a drawer']);

        new HandlePasskeyRegistration()->handle(new PasskeyRegistered($passkey->user, $passkey));

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::PasskeyAdded
                && $job->parameters === ['name' => 'Yubikey in a drawer']
                && $job->isAbout($passkey),
        );
    }

    #[Test]
    public function it_tells_the_owner_of_the_address(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $passkey = Passkey::factory()->create(['user_id' => $user->id, 'name' => 'MacBook Pro']);

        new HandlePasskeyRegistration()->handle(new PasskeyRegistered($passkey->user, $passkey));

        Notification::assertSentTo(
            $user,
            PasskeyAdded::class,
            fn (PasskeyAdded $notification): bool => $notification->name === 'MacBook Pro'
                && $notification->queue === 'high',
        );
    }
}
