<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Layouts;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SettingsPageTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_leads_back_to_the_settings_unless_it_is_told_otherwise(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->blade('<x-settings.page title="Logs" current="logs" :user="$user">Anything</x-settings.page>', ['user' => $user])
            ->assertSee(route('settings.index'), escape: false)
            ->assertSee('Anything');
    }

    #[Test]
    public function a_screen_reached_from_elsewhere_says_where_it_goes_back_to(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->blade(
                '<x-settings.page title="Two-factor" current="security" :user="$user" :back-href="route(\'settings.security.index\')" :back-label="__(\'Back to security\')">Anything</x-settings.page>',
                ['user' => $user],
            )
            ->assertSee(route('settings.security.index'), escape: false);
    }

    #[Test]
    public function a_screen_buried_deeper_may_show_a_trail_instead_of_one_way_back(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->blade(
                '<x-settings.page title="Share" current="templates" :user="$user" :crumbs="[[\'label\' => \'Templates\', \'url\' => \'/t\'], [\'label\' => \'Share\']]">Anything</x-settings.page>',
                ['user' => $user],
            )
            ->assertSee('Templates');
    }
}
