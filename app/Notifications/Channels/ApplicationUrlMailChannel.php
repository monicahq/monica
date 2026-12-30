<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Notifications\Channels;

use Illuminate\Notifications\Channels\MailChannel;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;
use Override;

class ApplicationUrlMailChannel extends MailChannel
{
    #[Override]
    public function send($notifiable, Notification $notification)
    {
        // An email sent during a request would otherwise take the host of its links from headers the visitor controls.
        URL::useOrigin((string) config('app.url'));

        try {
            return parent::send($notifiable, $notification);
        } finally {
            URL::useOrigin(null);
        }
    }
}
