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

class TestimonialApproved extends Notification implements HasEmailType, ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $reference,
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
            ->subject(__('Your testimonial was approved'))
            ->greeting(__('Thank you for sharing your experience'))
            ->line(__('An administrator read your testimonial :reference and approved it. It can now be added to the website.', ['reference' => $this->reference]))
            ->line(__('You will see it as published here once it is. You can withdraw it at any time.'))
            ->action(__('See your testimonial'), $this->url);
    }

    #[Override]
    public function emailType(): EmailType
    {
        return EmailType::TestimonialApproved;
    }
}
