<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\VaultDashboardViewModel;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class VaultDashboardViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_names_the_sections_in_screen_order_closed_until_the_person_opens_them(): void
    {
        $user = User::factory()->create(['dashboard_expanded_sections' => ['favourites', 'retired_section']]);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $sections = new VaultDashboardViewModel(user: $user, vault: $vault)->sections();

        $this->assertSame(['attention', 'favourites', 'recently_viewed'], array_column($sections, 'key'));
        $this->assertSame(['Needs your attention', 'Favourite people', 'Recently viewed'], array_column($sections, 'label'));
        $this->assertSame([false, true, false], array_column($sections, 'isExpanded'));
        $this->assertSame([
            route('reminders.index', $vault),
            route('contacts.index', ['vault' => $vault, 'filter' => 'favourites']),
            null,
        ], array_column($sections, 'viewAllUrl'));
        $this->assertSame(
            route('vaults.dashboard.sections.update', ['vault' => $vault, 'section' => 'favourites']),
            $sections[1]['toggleUrl'],
        );
    }

    #[Test]
    public function it_offers_keep_in_touch_only_once_somebody_in_the_vault_has_a_rhythm(): void
    {
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->assertNotContains('keep_in_touch', array_column(new VaultDashboardViewModel(user: $user, vault: $vault)->sections(), 'key'));

        $meredith = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Meredith', 'last_name' => 'Palmer', 'last_interaction_at' => '2026-09-01']);
        ContactRhythm::factory()->create(['contact_id' => $meredith->id]);

        DB::enableQueryLog();
        $closed = new VaultDashboardViewModel(user: $user, vault: $vault)->sections();
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertCount(1, $queries);
        $this->assertStringContainsString('exists', strtolower($queries[0]['query']));
        $this->assertSame([[], [], [], []], array_column($closed, 'people'));
        $this->assertSame([], array_column($closed, 'count'));

        $user->dashboard_expanded_sections = ['keep_in_touch'];
        $sections = new VaultDashboardViewModel(user: $user, vault: $vault)->sections();

        $this->assertSame(['attention', 'keep_in_touch', 'favourites', 'recently_viewed'], array_column($sections, 'key'));
        $this->assertSame(['Meredith Palmer'], array_column($sections[1]['people'], 'name'));
        $this->assertSame(route('vaults.keepInTouch.index', $vault), $sections[1]['viewAllUrl']);
    }

    #[Test]
    public function it_shows_the_first_five_favourites_in_name_order(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Pam', 'last_name' => 'Beesly', 'is_favourite' => true]);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Angela', 'last_name' => 'Martin', 'is_favourite' => true]);
        Contact::factory()->count(5)->create(['vault_id' => $vault->id, 'first_name' => 'Stanley', 'last_name' => 'Hudson', 'is_favourite' => true]);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Creed', 'last_name' => 'Bratton']);
        Contact::factory()->archived()->create(['vault_id' => $vault->id, 'first_name' => 'Roy', 'last_name' => 'Anderson', 'is_favourite' => true]);
        Contact::factory()->partial()->create(['vault_id' => $vault->id, 'first_name' => 'Todd', 'is_favourite' => true]);

        $user->dashboard_expanded_sections = ['favourites'];
        $favourites = new VaultDashboardViewModel(user: $user, vault: $vault)->sections()[1];

        $this->assertSame(
            ['Angela Martin', 'Pam Beesly', 'Stanley Hudson', 'Stanley Hudson', 'Stanley Hudson'],
            array_column($favourites['people'], 'name'),
        );
    }

    #[Test]
    public function it_lists_the_people_last_opened_newest_first_and_says_when(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-10-02 12:00:00', 'UTC'));
        $user = User::factory()->create(['timezone' => 'UTC']);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $other = Vault::factory()->create(['account_id' => $user->account_id]);

        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Oscar', 'last_name' => 'Martinez', 'last_consulted_at' => '2026-09-29 10:00:00']);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Kelly', 'last_name' => 'Kapoor', 'last_consulted_at' => '2026-10-02 08:00:00']);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Ryan', 'last_name' => 'Howard', 'last_consulted_at' => '2026-10-01 18:00:00']);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Toby', 'last_name' => 'Flenderson', 'last_consulted_at' => null]);
        Contact::factory()->create(['vault_id' => $other->id, 'first_name' => 'Holly', 'last_name' => 'Flax', 'last_consulted_at' => '2026-10-02 09:00:00']);

        $user->dashboard_expanded_sections = ['recently_viewed'];
        $recent = new VaultDashboardViewModel(user: $user, vault: $vault)->sections()[2];

        $this->assertSame(['Kelly Kapoor', 'Ryan Howard', 'Oscar Martinez'], array_column($recent['people'], 'name'));
        $this->assertSame('Today', $recent['people'][0]['line']);
        $this->assertStringContainsString('29', $recent['people'][2]['line']);
    }

    #[Test]
    public function it_offers_to_write_down_a_life_event_without_choosing_the_person(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael', 'is_me' => true]);

        $form = new VaultDashboardViewModel(user: $user, vault: $vault)->lifeEventForm();

        $this->assertNotNull($form);
        $this->assertTrue($form->choosesSubject());
        $this->assertNull($form->projection()['subject']);
    }

    #[Test]
    public function it_offers_no_life_event_form_in_a_vault_without_the_signed_in_person(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->assertNull(new VaultDashboardViewModel(user: $user, vault: $vault)->lifeEventForm());
    }
}
