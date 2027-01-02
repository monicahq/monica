<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Settings\Account\KeepInTouch;

use App\Models\NotificationPreference;
use App\Models\User;
use App\ViewModels\Settings\Account\KeepInTouch\KeepInTouchViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KeepInTouchViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_checks_disabled_by_default_and_suggests_weekly(): void
    {
        $user = User::factory()->create();
        NotificationPreference::query()->where('account_id', $user->account_id)->delete();

        $choices = new KeepInTouchViewModel(user: $user)->choices();

        $this->assertSame(['off', 'daily', 'weekly'], array_column($choices, 'value'));
        $this->assertSame(['Disabled', 'Daily', 'Weekly'], array_column($choices, 'label'));
        $this->assertSame([true, false, false], array_column($choices, 'checked'));
        $this->assertSame([false, false, true], array_column($choices, 'suggested'));
    }

    #[Test]
    public function it_says_the_email_arrives_at_the_hour_of_the_other_summaries(): void
    {
        $user = User::factory()->create();
        NotificationPreference::query()->where('account_id', $user->account_id)->delete();

        $this->assertSame('18:00', new KeepInTouchViewModel(user: $user)->hour());

        NotificationPreference::factory()->create(['account_id' => $user->account_id, 'digest_time' => '07:30:00']);

        $this->assertSame('07:30', new KeepInTouchViewModel(user: $user)->hour());
    }
}
