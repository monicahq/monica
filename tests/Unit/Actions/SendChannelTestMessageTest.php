<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\SendChannelTestMessage;
use App\Enums\NotificationChannelEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Account;
use App\Models\NotificationChannel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Notifications\RefusingChannel;
use Tests\TestCase;

final class SendChannelTestMessageTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_records_a_refused_test_on_the_channel_and_returns_the_reason(): void
    {
        Queue::fake();
        $this->app->make(ChannelManager::class)->extend('mail', fn (): RefusingChannel => new RefusingChannel);

        $account = Account::factory()->create();
        $user = User::factory()->create(['account_id' => $account->id]);
        $channel = NotificationChannel::query()
            ->where('account_id', $account->id)
            ->where('channel', NotificationChannelEnum::Email->value)
            ->firstOrFail();

        $outcome = new SendChannelTestMessage(
            user: $user,
            channel: $channel,
        )->execute();

        $this->assertSame(['sent' => false, 'reason' => 'Bad Request: chat not found'], $outcome);
        $this->assertSame(1, $channel->refresh()->consecutive_failures);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::NotificationChannelTested
                && $job->parameters === ['name' => 'Email', 'sent' => false]
                && $job->isAbout($channel),
        );
    }
}
