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

class MarketplaceListingApproved extends Notification implements HasEmailType, ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $listingName,
        public readonly int $versionNumber,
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
            ->subject(__(':name is in the marketplace', ['name' => $this->listingName]))
            ->greeting(__('It is in'))
            ->line(__('Version :version of :name has been approved and is now in the marketplace. Anybody can install it from today.', [
                'version' => $this->versionNumber,
                'name' => $this->listingName,
            ]))
            ->action(__('See it in the marketplace'), $this->url)
            ->line(__('An installed copy stays on the version it was installed at. When you publish a new one, everybody holding an older copy is told, and decides whether to move.'));
    }

    #[Override]
    public function emailType(): EmailType
    {
        return EmailType::MarketplaceListingApproved;
    }
}
