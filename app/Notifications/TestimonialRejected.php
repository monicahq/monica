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

class TestimonialRejected extends Notification implements HasEmailType, ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $reference,
        public readonly string $reason,
        public readonly string $url,
    ) {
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
            ->subject(__('Your testimonial was not approved'))
            ->greeting(__('Thank you for sharing your experience'))
            ->line(__('An administrator read your testimonial :reference and could not approve it as it stands.', ['reference' => $this->reference]))
            ->line(__('Reason: :reason', ['reason' => $this->reason]))
            ->line(__('You can edit it and send it again.'))
            ->action(__('Edit your testimonial'), $this->url);
    }

    #[Override]
    public function emailType(): EmailType
    {
        return EmailType::TestimonialRejected;
    }
}
