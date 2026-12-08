<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Jobs\RecordVaultVisit;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class VaultDashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_opens_what_needs_attention_on_a_page_of_its_own(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)->get(route('vaults.dashboard.attention', $vault))
            ->assertOk()
            ->assertSee('Nothing due this week')
            ->assertSee('href="'.route('reminders.index', $vault).'"', escape: false)
            ->assertDontSee('Add a life event');

        Queue::assertPushedOn('low', RecordVaultVisit::class);
    }

    #[Test]
    public function it_opens_the_people_to_keep_in_touch_with_once_somebody_has_a_rhythm(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $meredith = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Meredith', 'last_name' => 'Palmer', 'last_interaction_at' => '2020-01-01']);
        ContactRhythm::factory()->create(['contact_id' => $meredith->id]);

        $this->actingAs($user)->get(route('vaults.dashboard.keepInTouch', $vault))
            ->assertOk()
            ->assertSee('Meredith Palmer')
            ->assertSee('href="'.route('keepInTouch.index', $vault).'"', escape: false);
    }

    #[Test]
    public function it_sends_keep_in_touch_back_to_the_dashboard_while_nobody_has_a_rhythm(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)->get(route('vaults.dashboard.keepInTouch', $vault))
            ->assertRedirect(route('vaults.show', $vault));
    }

    #[Test]
    public function it_opens_the_favourite_people_on_a_page_of_their_own(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Pam', 'last_name' => 'Beesly', 'is_favourite' => true]);

        $this->actingAs($user)->get(route('vaults.dashboard.favourites', $vault))
            ->assertOk()
            ->assertSee('People you marked as a favourite on their page, one step away.')
            ->assertSee('Pam Beesly');
    }

    #[Test]
    public function it_opens_the_people_recently_viewed_on_a_page_of_their_own(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Kelly', 'last_name' => 'Kapoor', 'last_consulted_at' => now()]);

        $this->actingAs($user)->get(route('vaults.dashboard.recentlyViewed', $vault))
            ->assertOk()
            ->assertSee('The last people whose page you opened in this vault.')
            ->assertSee('Kelly Kapoor');
    }
}
