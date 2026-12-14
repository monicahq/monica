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

class TestimonialSubmitted extends Notification implements HasEmailType, ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $reference,
        public readonly string $displayName,
        public readonly string $body,
        public readonly bool $isResubmission,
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
            ->subject(__('New testimonial :reference to review', ['reference' => $this->reference]))
            ->greeting($this->isResubmission ? __('A testimonial was edited and sent again') : __('A new testimonial is waiting for review'))
            ->line(__('From :name', ['name' => $this->displayName]))
            ->line($this->body)
            ->action(__('Review the testimonial'), $this->url)
            ->outroLine(__('Nothing is published until an administrator approves it and marks it as published.'));
    }

    #[Override]
    public function emailType(): EmailType
    {
        return EmailType::TestimonialSubmitted;
    }
}
