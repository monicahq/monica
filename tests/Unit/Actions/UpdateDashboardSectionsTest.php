<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdateDashboardSections;
use App\Enums\DashboardSectionEnum;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateDashboardSectionsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_remembers_the_sections_kept_open_once_each_and_in_screen_order(): void
    {
        $user = User::factory()->create();

        $returned = new UpdateDashboardSections(
            user: $user,
            expanded: [DashboardSectionEnum::RecentlyViewed, DashboardSectionEnum::Attention, DashboardSectionEnum::RecentlyViewed],
        )->execute();

        $this->assertInstanceOf(User::class, $returned);
        $this->assertSame(['attention', 'recently_viewed'], $user->refresh()->dashboard_expanded_sections);
    }

    #[Test]
    public function it_closes_every_section_when_given_none(): void
    {
        $user = User::factory()->create(['dashboard_expanded_sections' => ['favourites']]);

        new UpdateDashboardSections(user: $user, expanded: [])->execute();

        $this->assertSame([], $user->refresh()->dashboard_expanded_sections);
    }

    #[Test]
    public function it_writes_nothing_when_the_choice_is_already_recorded(): void
    {
        $user = User::factory()->create(['dashboard_expanded_sections' => ['keep_in_touch']]);
        $user->updated_at = CarbonImmutable::parse('2020-01-01 00:00:00');
        $user->saveQuietly();

        new UpdateDashboardSections(user: $user, expanded: [DashboardSectionEnum::KeepInTouch])->execute();

        $this->assertSame('2020-01-01', $user->refresh()->updated_at->toDateString());
    }
}
