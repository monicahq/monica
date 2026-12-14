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

class TestimonialRemovalRequested extends Notification implements HasEmailType, ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $reference,
        public readonly string $displayName,
        public readonly bool $accountDeleted,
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
            ->subject(__('Testimonial :reference must be removed from the website', ['reference' => $this->reference]))
            ->greeting(__('A published testimonial is waiting to be removed'))
            ->line($this->accountDeleted
                ? __('The author of the testimonial of :name deleted their account, so the agreement to publish it is withdrawn.', ['name' => $this->displayName])
                : __('The author of the testimonial of :name withdrew it, so the agreement to publish it is withdrawn.', ['name' => $this->displayName]))
            ->line(__('Remove it from the website, then confirm the removal here. Confirming deletes the text and the photo for good.'))
            ->action(__('Open the removal requests'), $this->url);
    }

    #[Override]
    public function emailType(): EmailType
    {
        return EmailType::TestimonialRemovalRequested;
    }
}
