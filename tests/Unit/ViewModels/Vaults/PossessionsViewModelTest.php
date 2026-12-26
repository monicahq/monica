<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\PossessionLoanDirectionEnum;
use App\Enums\PossessionStatusEnum;
use App\Models\File;
use App\Models\Location;
use App\Models\Possession;
use App\Models\PossessionField;
use App\Models\PossessionFieldGroup;
use App\Models\PossessionLoan;
use App\Models\PossessionType;
use App\Models\Section;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\PossessionsViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PossessionsViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_is_empty_while_the_vault_holds_no_possession(): void
    {
        [$user, $vault] = $this->scranton();
        Possession::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id]);

        $viewModel = new PossessionsViewModel(user: $user, vault: $vault);

        $this->assertTrue($viewModel->isEmpty());
    }

    #[Test]
    public function it_is_not_empty_with_a_possession_sold_long_ago(): void
    {
        [$user, $vault] = $this->scranton();
        Possession::factory()->create(['vault_id' => $vault->id, 'status' => PossessionStatusEnum::Sold]);

        $viewModel = new PossessionsViewModel(user: $user, vault: $vault);

        $this->assertFalse($viewModel->isEmpty());
    }

    #[Test]
    public function it_offers_the_first_eight_types_of_the_account_by_name(): void
    {
        [$user, $vault] = $this->scranton();

        foreach (['Paper', 'Vehicle', 'Books', 'Wine', 'Tools', 'Watches', 'Art', 'Coins', 'Stamps'] as $name) {
            PossessionType::factory()->create(['account_id' => $user->account_id, 'name' => $name]);
        }

        PossessionType::factory()->create(['name' => 'Beets']);

        $viewModel = new PossessionsViewModel(user: $user, vault: $vault);

        $this->assertSame(['Art', 'Books', 'Coins', 'Paper', 'Stamps', 'Tools', 'Vehicle', 'Watches'], array_column($viewModel->types(), 'name'));
    }

    #[Test]
    public function it_names_the_first_two_fields_of_a_type_in_the_order_of_the_form(): void
    {
        [$user, $vault] = $this->scranton();
        $vehicle = PossessionType::factory()->create(['account_id' => $user->account_id, 'name' => 'Vehicle', 'icon' => 'car']);
        $purchase = PossessionFieldGroup::factory()->create(['possession_type_id' => $vehicle->id, 'name' => 'Purchase']);
        PossessionField::factory()->create(['possession_type_id' => $vehicle->id, 'name' => 'Mileage', 'position' => 1]);
        PossessionField::factory()->inGroup($purchase)->create(['name' => 'Dealer', 'position' => 2]);
        PossessionField::factory()->inGroup($purchase)->create(['name' => 'Registration', 'position' => 1]);

        $type = new PossessionsViewModel(user: $user, vault: $vault)->types()[0];

        $this->assertSame('Registration, Dealer', $type['fields']);
        $this->assertSame('car', $type['icon']);
        $this->assertSame(route('possessions.new', ['vault' => $vault, 'possessionType' => $vehicle]), $type['newUrl']);
    }

    #[Test]
    public function it_says_a_type_has_no_field_and_draws_it_with_the_stand_in_glyph(): void
    {
        [$user, $vault] = $this->scranton();
        PossessionType::factory()->create(['account_id' => $user->account_id, 'name' => 'Other', 'icon' => null]);

        $type = new PossessionsViewModel(user: $user, vault: $vault)->types()[0];

        $this->assertSame(Section::DEFAULT_ICON, $type['icon']);
    }

    #[Test]
    public function it_says_nothing_about_locations_when_the_account_has_none(): void
    {
        [$user, $vault] = $this->scranton();
        Location::factory()->create(['name' => 'Schrute Farms']);

        $viewModel = new PossessionsViewModel(user: $user, vault: $vault);

        $this->assertSame('', $viewModel->locationsLine());
        $this->assertFalse($viewModel->hasLocations());
    }

    #[Test]
    public function it_names_three_places_and_counts_the_ones_inside_them(): void
    {
        [$user, $vault] = $this->scranton();
        $office = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Office']);
        Location::factory()->inside($office)->create(['name' => 'Reception']);
        Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Warehouse']);
        Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Annex']);

        $viewModel = new PossessionsViewModel(user: $user, vault: $vault);

        $this->assertTrue($viewModel->hasLocations());
    }

    /** @return array{0: User, 1: Vault} */
    #[Test]
    public function it_lists_the_featured_possessions_in_their_order_and_the_others_by_name(): void
    {
        [$user, $vault] = $this->scranton();
        Possession::factory()->featured(2)->create(['vault_id' => $vault->id, 'name' => 'Dundie award']);
        Possession::factory()->featured(1)->create(['vault_id' => $vault->id, 'name' => 'Chrysler Sebring', 'description' => 'Drove it into the lake']);
        Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Paper shredder']);
        Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Beet cart']);
        Possession::factory()->create(['vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id, 'name' => 'Stapler in jello']);

        $viewModel = new PossessionsViewModel(user: $user, vault: $vault);

        $this->assertSame(['Chrysler Sebring', 'Dundie award'], array_column($viewModel->featured(), 'name'));
        $this->assertSame('Drove it into the lake', $viewModel->featured()[0]['description']);
        $this->assertSame(['Beet cart', 'Paper shredder'], array_column($viewModel->others(), 'name'));
    }

    #[Test]
    public function it_describes_each_possession_with_its_type_place_value_and_whether_it_is_lent(): void
    {
        app()->setLocale('en');
        [$user, $vault] = $this->scranton();
        $vehicle = PossessionType::factory()->create(['account_id' => $user->account_id, 'name' => 'Vehicle', 'icon' => 'car', 'colour' => '#3f5fd0']);
        $office = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Office']);
        $annex = Location::factory()->inside($office)->create(['name' => 'Annex']);
        $car = Possession::factory()->create(['vault_id' => $vault->id, 'possession_type_id' => $vehicle->id, 'name' => 'Chrysler Sebring', 'current_location_id' => $annex->id, 'declared_value' => '18400', 'declared_value_currency' => 'eur']);
        $award = Possession::factory()->create(['vault_id' => $vault->id, 'possession_type_id' => $vehicle->id, 'name' => 'Dundie award']);
        $pot = Possession::factory()->create(['vault_id' => $vault->id, 'possession_type_id' => $vehicle->id, 'name' => 'Teapot']);
        PossessionLoan::factory()->active()->create(['possession_id' => $car->id, 'direction' => PossessionLoanDirectionEnum::Lent]);
        PossessionLoan::factory()->returned()->create(['possession_id' => $award->id, 'direction' => PossessionLoanDirectionEnum::Lent]);
        PossessionLoan::factory()->active()->create(['possession_id' => $pot->id, 'direction' => PossessionLoanDirectionEnum::Borrowed]);

        [$sebring, $dundie, $teapot] = new PossessionsViewModel(user: $user, vault: $vault)->others();

        $this->assertSame('Vehicle', $sebring['type']);
        $this->assertSame('car', $sebring['icon']);
        $this->assertSame('Office › Annex', $sebring['place']);
        $this->assertSame('€18,400', $sebring['value']);
        $this->assertTrue($sebring['isLent']);
        $this->assertSame('—', $dundie['value']);
        $this->assertFalse($dundie['isLent']);
        $this->assertNull($dundie['photoUrl']);
        $this->assertFalse($teapot['isLent']);
    }

    #[Test]
    public function it_shows_the_preview_of_the_main_photo_even_when_another_was_added_first(): void
    {
        [$user, $vault] = $this->scranton();
        $car = Possession::factory()->featured(1)->create(['vault_id' => $vault->id, 'name' => 'Ford Crown Victoria']);
        $cart = Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Beet cart']);
        $dashboard = File::factory()->image()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $front = File::factory()->image()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $wheel = File::factory()->image()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $beets = File::factory()->image()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $car->photos()->attach($dashboard, ['is_main' => false]);
        $car->photos()->attach($front, ['is_main' => true]);
        $cart->photos()->attach($wheel, ['is_main' => false]);
        $cart->photos()->attach($beets, ['is_main' => true]);

        $viewModel = new PossessionsViewModel(user: $user, vault: $vault);

        $this->assertSame(
            route('files.variants.show', [$vault, $front, Possession::PHOTO_PREVIEW_PIXELS]),
            $viewModel->featured()[0]['photoUrl'],
        );
        $this->assertSame(
            route('files.variants.show', [$vault, $beets, Possession::PHOTO_PREVIEW_PIXELS]),
            $viewModel->others()[0]['photoUrl'],
        );
    }

    #[Test]
    public function it_reads_the_main_photos_without_a_query_per_possession(): void
    {
        [$user] = $this->scranton();

        $queriesFor = function (int $possessions) use ($user): int {
            $vault = Vault::factory()->create(['account_id' => $user->account_id]);

            for ($index = 0; $index < $possessions; $index++) {
                $possession = Possession::factory()->create(['vault_id' => $vault->id, 'is_featured' => $index % 2 === 0]);
                $possession->photos()->attach(File::factory()->image()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]), ['is_main' => true]);
                $possession->photos()->attach(File::factory()->image()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]), ['is_main' => false]);
            }

            DB::flushQueryLog();
            DB::enableQueryLog();
            $viewModel = new PossessionsViewModel(user: $user, vault: $vault);
            $viewModel->featured();
            $viewModel->others();
            $count = count(DB::getQueryLog());
            DB::disableQueryLog();

            return $count;
        };

        $queriesFor(1);

        $this->assertSame($queriesFor(3), $queriesFor(12));
    }

    #[Test]
    public function it_narrows_everything_to_a_location_and_the_locations_inside_it(): void
    {
        [$user, $vault] = $this->scranton();
        $office = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Office', 'address' => '1725 Slough Avenue, Scranton']);
        $annex = Location::factory()->inside($office)->create(['name' => 'Annex']);
        $warehouse = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Warehouse']);
        Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Paper shredder', 'current_location_id' => $office->id]);
        Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Beet cart', 'current_location_id' => $annex->id]);
        Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Forklift', 'current_location_id' => $warehouse->id]);

        $viewModel = new PossessionsViewModel(user: $user, vault: $vault, location: $office);

        $this->assertSame(['Beet cart', 'Paper shredder'], array_column($viewModel->others(), 'name'));
        $this->assertSame('Annex', $viewModel->others()[0]['place']);
        $this->assertSame('Office', $viewModel->selection()['name']);
        $this->assertSame('1725 Slough Avenue, Scranton', $viewModel->selection()['address']);
        $this->assertSame(2, $viewModel->selection()['count']);
        $this->assertStringContainsString('Office', $viewModel->othersTitle());
    }

    #[Test]
    public function it_counts_and_values_only_held_possessions_without_hiding_sold_items(): void
    {
        app()->setLocale('en');
        [$user, $vault] = $this->scranton();
        $office = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Office']);
        Possession::factory()
            ->count(4)
            ->sequence(
                ['name' => 'Dundie award', 'status' => PossessionStatusEnum::Owned, 'declared_value' => '50'],
                ['name' => 'Paper shredder', 'status' => PossessionStatusEnum::Owned, 'declared_value' => '75'],
                ['name' => 'Teapot', 'status' => PossessionStatusEnum::Ordered, 'declared_value' => '25'],
                ['name' => 'Beet cart', 'status' => PossessionStatusEnum::Sold, 'declared_value' => '500'],
            )
            ->create(['vault_id' => $vault->id, 'current_location_id' => $office->id, 'declared_value_currency' => 'eur']);
        $all = new PossessionsViewModel(user: $user, vault: $vault);
        $atOffice = new PossessionsViewModel(user: $user, vault: $vault, location: $office);

        $this->assertSame('3 possessions across 1 location, €150 declared.', $all->summary());

        foreach ([$all, $atOffice] as $viewModel) {
            $this->assertSame(3, $viewModel->selection()['count']);
            $this->assertSame('€150', $viewModel->selection()['value']);
            $this->assertContains('Beet cart', array_column($viewModel->others(), 'name'));
        }
    }

    #[Test]
    public function it_keeps_the_cents_of_declared_values_so_they_add_up_to_the_total(): void
    {
        app()->setLocale('en');
        [$user, $vault] = $this->scranton();
        Possession::factory()
            ->count(3)
            ->sequence(['name' => 'Dundie award'], ['name' => 'Paper shredder'], ['name' => 'Teapot'])
            ->create(['vault_id' => $vault->id, 'declared_value' => '2.50', 'declared_value_currency' => 'gbp']);
        $viewModel = new PossessionsViewModel(user: $user, vault: $vault);

        $this->assertSame(['£2.50', '£2.50', '£2.50'], array_column($viewModel->others(), 'value'));
        $this->assertSame('3 possessions, £7.50 declared.', $viewModel->summary());
        $this->assertSame('£7.50', $viewModel->selection()['value']);
    }

    #[Test]
    public function it_writes_declared_values_and_their_total_with_the_minor_units_of_the_currency(): void
    {
        app()->setLocale('en');
        [$user, $vault] = $this->scranton();
        Possession::factory()
            ->count(3)
            ->sequence(['name' => 'Dundie award'], ['name' => 'Paper shredder'], ['name' => 'Teapot'])
            ->create(['vault_id' => $vault->id, 'declared_value' => '2.50', 'declared_value_currency' => 'kwd']);
        Possession::factory()
            ->count(2)
            ->sequence(['name' => 'Coffee mug', 'declared_value' => '50'], ['name' => 'Beet cart', 'declared_value' => '50.00'])
            ->create(['vault_id' => $vault->id, 'declared_value_currency' => 'gbp']);
        Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Bonsai tree', 'declared_value' => '1500', 'declared_value_currency' => 'jpy']);
        $viewModel = new PossessionsViewModel(user: $user, vault: $vault);
        $values = array_column($viewModel->others(), 'value', 'name');

        $this->assertSame("KWD\u{00A0}2.500", $values['Teapot']);
        $this->assertSame('£50', $values['Coffee mug']);
        $this->assertSame('£50', $values['Beet cart']);
        $this->assertSame('¥1,500', $values['Bonsai tree']);
        $this->assertSame("¥1,500, £100, KWD\u{00A0}7.500", $viewModel->selection()['value']);
    }

    #[Test]
    public function it_splits_only_held_possessions_between_locations(): void
    {
        app()->setLocale('en');
        [$user, $vault] = $this->scranton();
        $office = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Office']);
        $annex = Location::factory()->inside($office)->create(['name' => 'Annex']);
        $archive = Location::factory()->inside($office)->create(['name' => 'Archive']);
        Possession::factory()
            ->count(7)
            ->sequence(
                ['current_location_id' => $annex->id],
                ['current_location_id' => $office->id],
                ['current_location_id' => $annex->id, 'status' => PossessionStatusEnum::Sold],
                ['current_location_id' => $office->id, 'status' => PossessionStatusEnum::Sold],
                ['current_location_id' => $archive->id, 'status' => PossessionStatusEnum::Sold],
                ['status' => PossessionStatusEnum::Sold],
                ['status' => PossessionStatusEnum::Sold],
            )
            ->create(['vault_id' => $vault->id]);
        $all = new PossessionsViewModel(user: $user, vault: $vault);
        $atOffice = new PossessionsViewModel(user: $user, vault: $vault, location: $office);

        $parts = array_column($atOffice->parts(), 'count', 'name');

        $this->assertSame(['Annex' => 1, 'No specific spot' => 1], $parts);
        $this->assertSame($atOffice->selection()['count'], array_sum($parts));
        $this->assertSame([], $all->parts());
    }

    #[Test]
    public function it_splits_a_location_between_the_locations_inside_it_and_its_own_spot(): void
    {
        [$user, $vault] = $this->scranton();
        $office = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Office']);
        $annex = Location::factory()->inside($office)->create(['name' => 'Annex']);
        $kitchen = Location::factory()->inside($office)->create(['name' => 'Kitchen']);
        Location::factory()->inside($office)->create(['name' => 'Conference room']);
        Possession::factory()->count(2)->create(['vault_id' => $vault->id, 'current_location_id' => $annex->id]);
        Possession::factory()->create(['vault_id' => $vault->id, 'current_location_id' => $kitchen->id]);
        Possession::factory()->create(['vault_id' => $vault->id, 'current_location_id' => $office->id]);

        $viewModel = new PossessionsViewModel(user: $user, vault: $vault, location: $office);

        $this->assertSame(['Annex', 'Kitchen'], array_slice(array_column($viewModel->parts(), 'name'), 0, 2));
        $this->assertSame([2, 1, 1], array_column($viewModel->parts(), 'count'));
    }

    #[Test]
    public function it_splits_every_possession_between_the_top_level_locations_and_none(): void
    {
        [$user, $vault] = $this->scranton();
        $office = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Office']);
        Possession::factory()->create(['vault_id' => $vault->id, 'current_location_id' => $office->id]);
        Possession::factory()->create(['vault_id' => $vault->id]);

        $viewModel = new PossessionsViewModel(user: $user, vault: $vault);

        $this->assertSame('Office', $viewModel->parts()[0]['name']);
    }

    #[Test]
    public function it_draws_no_split_below_two_parts(): void
    {
        [$user, $vault] = $this->scranton();
        $office = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Office']);
        Possession::factory()->create(['vault_id' => $vault->id, 'current_location_id' => $office->id]);

        $viewModel = new PossessionsViewModel(user: $user, vault: $vault);

        $this->assertSame([], $viewModel->parts());
        $this->assertSame('', $viewModel->partsLabel());
    }

    private function scranton(): array
    {
        $user = User::factory()->create();

        return [$user, Vault::factory()->create(['account_id' => $user->account_id])];
    }
}
