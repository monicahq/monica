<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\NotificationChannelEnum;
use App\Models\Contact;
use App\Models\NotificationChannel;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Task;
use App\Models\User;
use App\Notifications\ReminderDue;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Send one reminder to whoever asked, right now, to show what it will look like.
 */
class SendTestReminderNotification
{
    public function __construct(
        private readonly User $user,
        private readonly ReminderOccurrence $occurrence,
    ) {}

    public function execute(): void
    {
        if ($this->occurrence->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This deadline is in another account.');
        }

        $reminder = $this->occurrence->reminder;

        if (! $reminder instanceof Reminder) {
            throw new ModelNotFoundException('This deadline has no rule left to send.');
        }

        $locale = $this->user->locale ?? (string) config('app.locale');
        $record = $reminder->remindable;

        $this->user->notify(new ReminderDue(
            reminderName: $reminder->name,
            recordName: $record instanceof Contact || $record instanceof Task ? $record->name : '',
            sourceDate: $this->occurrence->local_date->format('Y-m-d'),
            whenItIsAbout: __('Due :date', ['date' => $this->occurrence->local_date->locale($locale)->isoFormat('LL')], $locale),
            channel: $this->emailChannel(),
        )->locale($locale));
    }

    /**
     * A preview goes out by email whatever the account has switched on, since
     * that is the channel the address on the user already answers for.
     */
    private function emailChannel(): NotificationChannel
    {
        return NotificationChannel::query()
            ->where('account_id', $this->user->account_id)
            ->where('channel', NotificationChannelEnum::Email->value)
            ->firstOrFail();
    }
}
