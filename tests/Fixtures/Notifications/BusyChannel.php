<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Fixtures\Notifications;

use Illuminate\Notifications\Notification;
use RuntimeException;

class BusyChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        throw new RuntimeException('The service is busy, try again later.');
    }
}
