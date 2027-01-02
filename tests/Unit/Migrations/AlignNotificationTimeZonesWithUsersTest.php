<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Migrations;

use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AlignNotificationTimeZonesWithUsersTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_gives_each_account_the_time_zone_of_its_own_user(): void
    {
        $michael = User::factory()->create(['timezone' => 'America/New_York']);
        $dwight = User::factory()->create(['timezone' => 'Europe/Paris']);
        $preferenceOfDwight = NotificationPreference::factory()->create(['account_id' => $dwight->account_id, 'timezone' => 'Asia/Tokyo']);
        $preferenceOfMichael = NotificationPreference::factory()->create(['account_id' => $michael->account_id, 'timezone' => 'UTC']);

        $this->migration()->up();

        $this->assertSame('America/New_York', $preferenceOfMichael->refresh()->timezone);
        $this->assertSame('Europe/Paris', $preferenceOfDwight->refresh()->timezone);
    }

    #[Test]
    public function it_leaves_an_account_already_in_the_time_zone_of_its_user_alone(): void
    {
        $user = User::factory()->create(['timezone' => 'Europe/Paris']);
        $preference = NotificationPreference::factory()->create(['account_id' => $user->account_id, 'timezone' => 'Europe/Paris']);

        $this->migration()->up();

        $this->assertSame('Europe/Paris', $preference->refresh()->timezone);
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2027_01_01_000000_align_notification_time_zones_with_users.php');
    }
}
