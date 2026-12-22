<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Jobs\RecordVaultVisit;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DashboardSectionControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_opens_a_section_and_returns_to_the_dashboard(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)
            ->put(route('vaults.dashboard.sections.update', ['vault' => $vault, 'section' => 'attention']), ['expanded' => '1'])
            ->assertRedirect(route('vaults.show', $vault))
            ->assertSessionHas('dashboardSectionToggled', 'attention');

        $this->assertSame(['attention'], $user->refresh()->dashboard_expanded_sections);
    }

    #[Test]
    public function it_returns_only_the_toggled_section_and_skips_people_when_closing(): void
    {
        $user = User::factory()->create(['dashboard_expanded_sections' => ['favourites']]);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Pam', 'last_name' => 'Beesly', 'last_consulted_at' => now()]);
        Contact::factory()->create(['vault_id' => $vault->id, 'is_favourite' => true, 'last_consulted_at' => null]);

        Queue::fake();
        $loaded = 0;
        Contact::retrieved(function () use (&$loaded): void {
            $loaded++;
        });

        $url = route('vaults.dashboard.sections.update', ['vault' => $vault, 'section' => 'recently_viewed']);
        $this->actingAs($user)->withHeaders(['X-Alpine-Request' => 'true', 'X-Alpine-Target' => 'dashboard-section-recently_viewed notifications']);

        $this->put($url, ['expanded' => '1'])
            ->assertOk()
            ->assertViewIs('app.vaults._dashboard-section')
            ->assertSee('id="dashboard-section-recently_viewed-people"', false)
            ->assertSee('x-autofocus')
            ->assertSee('Pam Beesly')
            ->assertDontSee('dashboard-section-favourites')
            ->assertDontSee('dashboard-timeline')
            ->assertDontSee('tabular-nums');

        $this->assertSame(1, $loaded);
        $this->assertSame(['favourites', 'recently_viewed'], $user->refresh()->dashboard_expanded_sections);

        $this->put($url, ['expanded' => '0'])
            ->assertOk()
            ->assertSee('aria-expanded="false"', false)
            ->assertDontSee('Pam Beesly')
            ->assertDontSee('dashboard-section-recently_viewed-people');

        $this->assertSame(1, $loaded);
        $this->assertSame(['favourites'], $user->refresh()->dashboard_expanded_sections);
        Queue::assertNotPushed(RecordVaultVisit::class);
    }

    #[Test]
    public function it_hides_keep_in_touch_if_the_last_rhythm_is_gone_when_toggled(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)
            ->withHeaders(['X-Alpine-Request' => 'true', 'X-Alpine-Target' => 'dashboard-section-keep_in_touch'])
            ->put(route('vaults.dashboard.sections.update', ['vault' => $vault, 'section' => 'keep_in_touch']), ['expanded' => '1'])
            ->assertOk()
            ->assertSee('id="dashboard-section-keep_in_touch" hidden', false)
            ->assertDontSee('Keep in touch');
    }

    #[Test]
    public function it_refuses_a_request_that_does_not_say_open_or_closed(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)
            ->put(route('vaults.dashboard.sections.update', ['vault' => $vault, 'section' => 'attention']), ['expanded' => 'sometimes'])
            ->assertSessionHasErrors('expanded');

        $this->assertNull($user->refresh()->dashboard_expanded_sections);
    }

    #[Test]
    public function it_answers_not_found_for_a_section_that_does_not_exist(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)
            ->put(route('vaults.show', $vault).'/dashboard/sections/dundies', ['expanded' => '1'])
            ->assertNotFound();
    }
}
