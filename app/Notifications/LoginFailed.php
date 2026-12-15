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

class LoginFailed extends Notification implements HasEmailType, ShouldQueue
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
            ->subject(__('Failed sign-in attempt on your :app account', ['app' => config('app.name')]))
            ->greeting(__('Failed sign-in attempt'))
            ->line(__('Somebody tried to sign in to your account and gave the wrong password. If that was you, try again, or use a sign-in link instead.'))
            ->panel(__('If it was not you, change your password now. Somebody knows your email address and is guessing.'));
    }

    #[Override]
    public function emailType(): EmailType
    {
        return EmailType::LoginFailed;
    }
}
