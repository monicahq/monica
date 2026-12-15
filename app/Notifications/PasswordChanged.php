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

class PasswordChanged extends Notification implements HasEmailType, ShouldQueue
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
            ->subject(__('Your :app password was changed', ['app' => config('app.name')]))
            ->greeting(__('Your password was changed'))
            ->line(__('Your account now signs in with a new password. The previous one no longer works.'))
            ->panel(__('If you did not change it, somebody else may have reached your account. Ask for a link to choose a new password straight away.'));
    }

    #[Override]
    public function emailType(): EmailType
    {
        return EmailType::PasswordChanged;
    }
}
