<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\RecordChannelFailure;
use App\Enums\LogSourceEnum;
use App\Enums\NotificationChannelEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Account;
use App\Models\NotificationChannel;
use App\Models\User;
use App\Notifications\ChannelDisabled;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RecordChannelFailureTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_counts_one_refusal_against_the_channel(): void
    {
        NotificationFacade::fake();
        $channel = $this->channel();

        new RecordChannelFailure(channel: $channel, reason: 'The room does not exist.')->execute();

        $this->assertDatabaseHas('notification_channels', [
            'id' => $channel->id,
            'consecutive_failures' => 1,
            'is_enabled' => true,
        ]);
        NotificationFacade::assertNothingSent();
    }

    #[Test]
    public function it_counts_every_refusal_of_two_sends_running_at_once(): void
    {
        NotificationFacade::fake();
        $channel = $this->channel();
        $sameChannel = NotificationChannel::query()->findOrFail($channel->id);

        new RecordChannelFailure(channel: $channel, reason: 'The room does not exist.')->execute();
        new RecordChannelFailure(channel: $sameChannel, reason: 'The room does not exist.')->execute();

        $this->assertSame(2, $channel->refresh()->consecutive_failures);
    }

    #[Test]
    public function it_says_nothing_when_another_send_has_just_switched_the_channel_off(): void
    {
        NotificationFacade::fake();
        Queue::fake();
        $channel = $this->channel();
        $channel->update(['consecutive_failures' => (int) config('monica.notification_channel_failure_threshold') - 1]);
        $isSwitchedOff = false;
        DB::listen(function (QueryExecuted $query) use ($channel, &$isSwitchedOff): void {
            if ($isSwitchedOff || ! str_starts_with($query->sql, 'select')) {
                return;
            }

            $isSwitchedOff = true;
            DB::table('notification_channels')->where('id', $channel->id)->update(['is_enabled' => false, 'disabled_reason' => 'The bot was blocked.']);
        });

        new RecordChannelFailure(channel: $channel, reason: 'The room does not exist.')->execute();

        $this->assertSame('The bot was blocked.', $channel->refresh()->disabled_reason);
        Queue::assertNotPushed(LogUserAction::class);
        NotificationFacade::assertNothingSent();
    }

    #[Test]
    public function it_clears_a_refusal_counted_by_another_send(): void
    {
        NotificationFacade::fake();
        $channel = $this->channel();
        $sameChannel = NotificationChannel::query()->findOrFail($channel->id);
        new RecordChannelFailure(channel: $sameChannel, reason: 'The room does not exist.')->execute();

        $channel->clearFailures();

        $this->assertSame(0, $channel->refresh()->consecutive_failures);
    }

    #[Test]
    public function it_switches_the_channel_off_once_the_refusals_reach_the_threshold(): void
    {
        NotificationFacade::fake();
        Queue::fake();
        $channel = $this->channel();
        $channel->update(['consecutive_failures' => (int) config('monica.notification_channel_failure_threshold') - 1]);

        new RecordChannelFailure(channel: $channel, reason: 'The token has been revoked.')->execute();

        $this->assertDatabaseHas('notification_channels', [
            'id' => $channel->id,
            'is_enabled' => false,
            'disabled_reason' => 'The token has been revoked.',
        ]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::NotificationChannelGaveUp
                && ! $job->user instanceof User
                && $job->source === LogSourceEnum::System
                && $job->parameters === ['name' => 'Telegram', 'reason' => 'The token has been revoked.'],
        );
    }

    #[Test]
    public function it_says_so_on_a_channel_that_still_works(): void
    {
        NotificationFacade::fake();
        $channel = $this->channel();
        $channel->update(['consecutive_failures' => (int) config('monica.notification_channel_failure_threshold') - 1]);

        new RecordChannelFailure(channel: $channel, reason: 'The token has been revoked.')->execute();

        NotificationFacade::assertSentTo(
            $channel->account->user,
            ChannelDisabled::class,
            fn (ChannelDisabled $sent): bool => $sent->channelName === 'Telegram'
                && $sent->reason === 'The token has been revoked.'
                && $sent->via($channel->account->user) === ['mail'],
        );
    }

    #[Test]
    public function it_says_so_once_rather_than_on_every_refusal_after(): void
    {
        NotificationFacade::fake();
        $channel = $this->channel();
        $channel->update([
            'consecutive_failures' => (int) config('monica.notification_channel_failure_threshold'),
            'is_enabled' => false,
            'disabled_reason' => 'The token has been revoked.',
        ]);

        new RecordChannelFailure(channel: $channel, reason: 'Still nothing.')->execute();

        NotificationFacade::assertNothingSent();
    }

    #[Test]
    public function a_reason_longer_than_the_column_is_cut_rather_than_refused(): void
    {
        NotificationFacade::fake();
        $channel = $this->channel();
        $channel->update(['consecutive_failures' => (int) config('monica.notification_channel_failure_threshold') - 1]);

        new RecordChannelFailure(channel: $channel, reason: str_repeat('a', 400))->execute();

        $this->assertSame(255, mb_strlen((string) $channel->refresh()->disabled_reason));
    }

    #[Test]
    public function any_success_forgets_what_was_counted(): void
    {
        $channel = $this->channel();
        $channel->update(['consecutive_failures' => 3]);

        $channel->clearFailures();

        $this->assertSame(0, $channel->refresh()->consecutive_failures);
    }

    #[Test]
    public function it_logs_nothing_for_a_refusal_that_did_not_reach_the_threshold(): void
    {
        NotificationFacade::fake();
        Queue::fake();

        new RecordChannelFailure(channel: $this->channel(), reason: 'A hiccup.')->execute();

        Queue::assertNotPushed(LogUserAction::class);
    }

    private function channel(): NotificationChannel
    {
        $account = Account::factory()->create();
        User::factory()->create(['account_id' => $account->id]);

        $channel = NotificationChannel::query()
            ->where('account_id', $account->id)
            ->where('channel', NotificationChannelEnum::Telegram->value)
            ->firstOrFail();

        $channel->fill([
            'is_enabled' => true,
            'destination' => '918273645',
            'proven_at' => now(),
        ])->save();

        return $channel;
    }
}
