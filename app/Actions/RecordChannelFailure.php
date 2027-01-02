<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\LogSourceEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\NotificationChannel;
use App\Notifications\ChannelDisabled;

/**
 * Count one refusal against a channel and, past the threshold, switch the
 * channel off and say so. A channel that has quietly stopped working is worse
 * than one that is plainly off, so the account is told the moment we give up on
 * it, on a channel that still works.
 */
class RecordChannelFailure
{
    public function __construct(
        private readonly NotificationChannel $channel,
        private readonly string $reason,
    ) {}

    public function execute(): NotificationChannel
    {
        NotificationChannel::query()
            ->whereKey($this->channel->id)
            ->increment('consecutive_failures');

        $this->channel->refresh();

        if ($this->channel->consecutive_failures >= $this->threshold()) {
            $this->giveUp();
        }

        return $this->channel;
    }

    private function threshold(): int
    {
        return max(1, (int) config('monica.notification_channel_failure_threshold'));
    }

    private function giveUp(): void
    {
        $hasSwitchedItOff = NotificationChannel::query()
            ->whereKey($this->channel->id)
            ->where('is_enabled', true)
            ->update([
                'is_enabled' => false,
                'disabled_reason' => mb_substr($this->reason, 0, 255),
            ]) === 1;

        $this->channel->refresh();

        if (! $hasSwitchedItOff) {
            return;
        }

        $user = $this->channel->account->user;

        LogUserAction::dispatch(
            account: $this->channel->account,
            user: null,
            action: UserActionEnum::NotificationChannelGaveUp,
            parameters: ['name' => __($this->channel->channel->label()), 'reason' => $this->channel->disabled_reason],
            loggable: $this->channel,
            source: LogSourceEnum::System,
        );

        if ($user !== null) {
            $user->notify(new ChannelDisabled(
                channelName: __($this->channel->channel->label()),
                reason: $this->channel->disabled_reason,
            )->locale($user->locale ?? (string) config('app.locale')));
        }
    }
}
