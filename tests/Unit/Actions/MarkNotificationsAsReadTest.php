<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\MarkNotificationsAsRead;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MarkNotificationsAsReadTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function marking_every_one_read_keeps_the_instant_an_earlier_one_was_first_read(): void
    {
        $user = User::factory()->create();
        $readOnMonday = Notification::factory()->create([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'title' => 'Birthday, Michael Scott',
            'read_at' => '2026-03-02 09:00:00',
        ]);
        $unread = Notification::factory()->create([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'title' => 'Anniversary, Jim Halpert',
        ]);

        $this->travelTo('2026-03-06 17:00:00');

        $marked = new MarkNotificationsAsRead(user: $user)->execute();

        $this->assertSame(1, $marked);
        $this->assertSame('2026-03-02 09:00:00', $readOnMonday->refresh()->read_at->toDateTimeString());
        $this->assertSame('2026-03-06 17:00:00', $unread->refresh()->read_at->toDateTimeString());
    }
}
