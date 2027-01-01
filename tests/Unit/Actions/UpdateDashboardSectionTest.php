<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UpdateDashboardSection;
use App\Enums\DashboardSectionEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateDashboardSectionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_opens_a_section_beside_those_already_open(): void
    {
        $user = User::factory()->create(['dashboard_expanded_sections' => ['recently_viewed']]);

        $returned = new UpdateDashboardSection(
            user: $user,
            section: DashboardSectionEnum::Attention,
            isExpanded: true,
        )->execute();

        $this->assertInstanceOf(User::class, $returned);
        $this->assertSame(['attention', 'recently_viewed'], $user->refresh()->dashboard_expanded_sections);
    }

    #[Test]
    public function it_closes_a_section_and_leaves_the_others_open(): void
    {
        $user = User::factory()->create(['dashboard_expanded_sections' => ['attention', 'favourites']]);

        new UpdateDashboardSection(
            user: $user,
            section: DashboardSectionEnum::Attention,
            isExpanded: false,
        )->execute();

        $this->assertSame(['favourites'], $user->refresh()->dashboard_expanded_sections);
    }

    #[Test]
    public function it_keeps_a_section_opened_by_another_request_since_the_user_was_loaded(): void
    {
        $user = User::factory()->create(['dashboard_expanded_sections' => []]);
        $loadedBefore = User::query()->findOrFail($user->id);

        new UpdateDashboardSection(user: $user, section: DashboardSectionEnum::Attention, isExpanded: true)->execute();
        $returned = new UpdateDashboardSection(user: $loadedBefore, section: DashboardSectionEnum::Favourites, isExpanded: true)->execute();

        $this->assertSame(['attention', 'favourites'], $returned->dashboard_expanded_sections);
        $this->assertSame(['attention', 'favourites'], $user->refresh()->dashboard_expanded_sections);
    }
}
