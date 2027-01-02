<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdateGettingStartedGuideMinimization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateGettingStartedGuideMinimizationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_remembers_how_the_guide_is_left_and_logs_nothing(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $this->assertNull($user->refresh()->is_getting_started_guide_minimized);

        new UpdateGettingStartedGuideMinimization(user: $user, isMinimized: true)->execute();
        $this->assertTrue($user->refresh()->is_getting_started_guide_minimized);

        new UpdateGettingStartedGuideMinimization(user: $user, isMinimized: false)->execute();
        $this->assertFalse($user->refresh()->is_getting_started_guide_minimized);

        Queue::assertNothingPushed();
    }
}
