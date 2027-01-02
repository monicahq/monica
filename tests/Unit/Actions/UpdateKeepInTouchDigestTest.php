<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdateKeepInTouchDigest;
use App\Enums\KeepInTouchDigestEnum;
use App\Enums\NotificationDeliveryModeEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateKeepInTouchDigestTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_sets_the_email_and_leaves_the_other_preferences_alone(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        NotificationPreference::query()->where('account_id', $user->account_id)->delete();
        NotificationPreference::factory()->create([
            'account_id' => $user->account_id,
            'delivery_mode' => NotificationDeliveryModeEnum::Digest,
            'digest_time' => '07:30',
        ]);

        $preference = new UpdateKeepInTouchDigest(user: $user, digest: KeepInTouchDigestEnum::Daily)->execute();

        $this->assertDatabaseHas('notification_preferences', [
            'id' => $preference->id,
            'keep_in_touch_digest' => 'daily',
            'delivery_mode' => 'digest',
            'digest_time' => '07:30',
        ]);

        Queue::assertPushedOn(
            queue: 'low',
            job: LogUserAction::class,
            callback: fn (LogUserAction $job): bool => $job->action === UserActionEnum::KeepInTouchDigestUpdate
                && $job->parameters === ['frequency' => 'Daily'],
        );
    }

    #[Test]
    public function it_creates_the_preferences_of_an_account_that_has_none_yet(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        NotificationPreference::query()->where('account_id', $user->account_id)->delete();

        new UpdateKeepInTouchDigest(user: $user, digest: KeepInTouchDigestEnum::Weekly)->execute();

        $this->assertDatabaseHas('notification_preferences', [
            'account_id' => $user->account_id,
            'keep_in_touch_digest' => 'weekly',
        ]);
    }
}
