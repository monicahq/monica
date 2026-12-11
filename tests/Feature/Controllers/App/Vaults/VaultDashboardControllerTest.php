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
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\DataProvider;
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

    /** @return array<string, array{string}> */
    public static function keepInTouchViews(): array
    {
        return [
            'needs attention' => ['vaults.dashboard.keepInTouch'],
            'upcoming' => ['vaults.dashboard.keepInTouch.upcoming'],
            'all' => ['vaults.dashboard.keepInTouch.all'],
        ];
    }

    #[Test]
    #[DataProvider('keepInTouchViews')]
    public function it_opens_every_view_of_keep_in_touch_even_while_nobody_has_a_rhythm(string $route): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)->get(route($route, $vault))
            ->assertOk()
            ->assertSee('Needs attention')
            ->assertSee('Nobody to keep in touch with yet');
    }

    #[Test]
    public function it_offers_the_quick_actions_of_somebody_who_needs_attention(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $creed = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Creed', 'last_name' => 'Bratton', 'last_interaction_at' => '2026-09-01']);
        ContactRhythm::factory()->create(['contact_id' => $creed->id]);

        $this->actingAs($user)->get(route('vaults.dashboard.keepInTouch', $vault))
            ->assertOk()
            ->assertSee('Creed Bratton')
            ->assertSee('action="'.route('contacts.rhythm.snooze.update', ['vault' => $vault, 'contact' => $creed]).'"', escape: false)
            ->assertSee('name="return" value="needs_attention"', escape: false)
            ->assertSee('aria-label="Turn off Keep in touch with Creed Bratton"', escape: false);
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
