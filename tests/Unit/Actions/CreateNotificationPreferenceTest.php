<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateNotificationPreference;
use App\Enums\NotificationDeliveryModeEnum;
use App\Models\Account;
use App\Models\NotificationChannel;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

final class CreateNotificationPreferenceTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_gives_an_account_the_row_delivery_reads(): void
    {
        $account = Account::factory()->create();
        User::factory()->create(['account_id' => $account->id, 'timezone' => 'America/New_York']);

        $preference = new CreateNotificationPreference(account: $account->refresh())->execute();

        $this->assertInstanceOf(NotificationPreference::class, $preference);
        $this->assertDatabaseHas('notification_preferences', [
            'account_id' => $account->id,
            'quiet_hours_are_enabled' => false,
            'delivery_mode' => NotificationDeliveryModeEnum::Immediate->value,
            'timezone' => 'America/New_York',
        ]);
    }

    #[Test]
    public function only_the_channels_asking_for_nothing_are_switched_on_to_start_with(): void
    {
        $account = Account::factory()->create();

        new CreateNotificationPreference(account: $account)->execute();

        $this->assertDatabaseHas('notification_channels', ['account_id' => $account->id, 'channel' => 'in_app', 'is_enabled' => true]);
        $this->assertDatabaseHas('notification_channels', ['account_id' => $account->id, 'channel' => 'email', 'is_enabled' => true]);

        foreach (['telegram', 'sms'] as $channel) {
            $this->assertDatabaseHas('notification_channels', ['account_id' => $account->id, 'channel' => $channel, 'is_enabled' => false]);
        }

        $this->assertSame(4, NotificationChannel::query()->where('account_id', $account->id)->count());
    }

    #[Test]
    public function it_keeps_a_channel_the_account_already_has(): void
    {
        $account = Account::factory()->create();
        NotificationChannel::query()->where('account_id', $account->id)->where('channel', '!=', 'email')->delete();
        NotificationChannel::query()->updateOrCreate(['account_id' => $account->id, 'channel' => 'email'], ['is_enabled' => false]);

        new CreateNotificationPreference(account: $account)->execute();

        $this->assertDatabaseHas('notification_channels', ['account_id' => $account->id, 'channel' => 'email', 'is_enabled' => false]);
        $this->assertSame(4, NotificationChannel::query()->where('account_id', $account->id)->count());
    }

    #[Test]
    public function it_falls_back_to_utc_when_the_account_holds_nobody(): void
    {
        $account = Account::factory()->create();

        $preference = new CreateNotificationPreference(account: $account)->execute();

        $this->assertSame('UTC', $preference->timezone);
    }

    #[Test]
    public function it_writes_nothing_when_the_account_already_has_the_row(): void
    {
        $account = Account::factory()->create();

        new CreateNotificationPreference(account: $account)->execute();
        new CreateNotificationPreference(account: $account)->execute();

        $this->assertSame(1, NotificationPreference::query()->where('account_id', $account->id)->count());
        $this->assertSame(4, NotificationChannel::query()->where('account_id', $account->id)->count());
    }

    #[Test]
    public function it_leaves_no_row_behind_when_the_channels_could_not_be_written(): void
    {
        $account = Account::factory()->create();
        NotificationChannel::query()->where('account_id', $account->id)->delete();

        DB::listen(function (QueryExecuted $query): void {
            throw_if(
                str_contains($query->sql, 'insert into') && str_contains($query->sql, 'notification_channels'),
                RuntimeException::class,
            );
        });

        rescue(fn (): NotificationPreference => new CreateNotificationPreference(account: $account)->execute(), report: false);

        $this->assertDatabaseMissing('notification_preferences', ['account_id' => $account->id]);
    }
}
