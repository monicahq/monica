<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Notifications;

use App\Contracts\HasEmailType;
use App\Enums\EmailType;
use App\Models\User;
use App\Notifications\Messages\MailMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Override;

class PasswordSet extends Notification implements HasEmailType, ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        $this->onQueue('high');
    }

    /** @return array<int, string> */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return new MailMessage()
            ->subject(__('A password was set on your :app account', ['app' => config('app.name')]))
            ->greeting(__('A password was set'))
            ->line(__('Your account can now be signed in to with a password, as well as with any passkey you hold.'))
            ->panel(__('If you did not set it, somebody else may have reached your account. Remove it and change it from your security settings now.'));
    }

    #[Override]
    public function emailType(): EmailType
    {
        return EmailType::PasswordSet;
    }
}
