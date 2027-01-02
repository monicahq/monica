<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Settings\Account\Locations;

use App\Models\Location;
use App\Models\PossessionLocationStay;
use App\Models\User;
use App\ViewModels\Settings\Account\Locations\LocationsViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LocationsViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_locations_of_the_account_as_a_tree_sorted_by_name(): void
    {
        $user = User::factory()->create();
        $scranton = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Scranton']);
        Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Nashua']);
        Location::factory()->inside($scranton)->create(['name' => 'Warehouse']);
        Location::factory()->inside($scranton)->create(['name' => 'Annex']);
        Location::factory()->create(['name' => 'Stamford']);

        $tree = new LocationsViewModel(user: $user)->tree();

        $this->assertSame(['Nashua', 'Scranton'], array_column($tree, 'name'));
        $this->assertSame(['Annex', 'Warehouse'], array_column($tree[1]['children'], 'name'));
        $this->assertSame(2, $tree[1]['children'][0]['level']);
    }

    #[Test]
    public function it_writes_an_address_holding_non_ascii_characters_on_one_line(): void
    {
        $user = User::factory()->create();
        Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Branch', 'address' => "ul. Długa 1\nŁódź ą"]);

        $tree = new LocationsViewModel(user: $user)->tree();

        $this->assertSame('ul. Długa 1, Łódź ą', $tree[0]['line']);
    }

    #[Test]
    public function it_names_the_locations_offered_as_a_parent_by_their_path(): void
    {
        $user = User::factory()->create();
        $scranton = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Scranton']);
        $nashua = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Nashua']);
        Location::factory()->inside($scranton)->create(['name' => 'Warehouse']);
        Location::factory()->inside($nashua)->create(['name' => 'Warehouse']);

        $options = new LocationsViewModel(user: $user, creating: true)->parentOptions();

        $this->assertSame(
            ['Nashua', 'Nashua › Warehouse', 'Scranton', 'Scranton › Warehouse'],
            array_column($options, 'label'),
        );
    }

    #[Test]
    public function it_leaves_the_edited_location_and_everything_inside_it_out_of_the_parents(): void
    {
        $user = User::factory()->create();
        $scranton = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Scranton']);
        $warehouse = Location::factory()->inside($scranton)->create(['name' => 'Warehouse']);
        Location::factory()->inside($warehouse)->create(['name' => 'Shelf 3']);
        Location::factory()->inside($scranton)->create(['name' => 'Annex']);

        $options = new LocationsViewModel(user: $user, editing: $warehouse)->parentOptions();

        $this->assertSame(['Scranton', 'Scranton › Annex'], array_column($options, 'label'));
    }

    #[Test]
    public function it_says_why_a_location_holding_another_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $scranton = Location::factory()->create(['account_id' => $user->account_id]);
        Location::factory()->inside($scranton)->create();

        $tree = new LocationsViewModel(user: $user)->tree();

        $this->assertFalse($tree[0]['mayBeDeleted']);
        $this->assertTrue($tree[0]['children'][0]['mayBeDeleted']);
    }

    #[Test]
    public function it_titles_the_form_after_what_it_does(): void
    {
        $user = User::factory()->create();
        Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Scranton']);

        $this->assertFalse(new LocationsViewModel(user: $user)->formIsOpen());
    }

    #[Test]
    public function it_says_when_the_account_has_no_location(): void
    {
        $user = User::factory()->create();

        $this->assertTrue(new LocationsViewModel(user: $user)->isEmpty());
    }

    #[Test]
    public function it_counts_the_possession_stays_of_every_location_in_one_query(): void
    {
        $user = User::factory()->create();
        $locations = Location::factory()->count(25)->create(['account_id' => $user->account_id]);
        PossessionLocationStay::factory()->create([
            'account_id' => $user->account_id,
            'location_id' => $locations->first()->id,
        ]);

        DB::enableQueryLog();
        $tree = new LocationsViewModel(user: $user)->tree();
        $stayQueries = collect(DB::getQueryLog())
            ->filter(fn (array $query): bool => str_contains($query['query'], 'possession_location_stays'));
        DB::disableQueryLog();

        $this->assertCount(1, $stayQueries);
        $this->assertCount(25, $tree);
        $this->assertSame(1, collect($tree)->where('mayBeDeleted', false)->count());
    }
}
