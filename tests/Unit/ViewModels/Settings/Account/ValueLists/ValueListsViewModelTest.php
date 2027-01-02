<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Settings\Account\ValueLists;

use App\Enums\ValueListEnum;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\ViewModels\Settings\Account\ValueLists\ValueListsViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ValueListsViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_gives_the_lists_of_the_account_in_order(): void
    {
        $user = User::factory()->create();
        ValueList::factory()->create([
            'account_id' => $user->account_id,
            'name' => 'Phone labels',
            'position' => 2,
        ]);
        ValueList::factory()->create([
            'account_id' => $user->account_id,
            'name' => 'Job titles',
            'position' => 1,
        ]);

        $lists = new ValueListsViewModel(user: $user)->lists();

        $this->assertCount(2, $lists);
        $this->assertSame('Job titles', $lists[0]['name']);
        $this->assertSame('Phone labels', $lists[1]['name']);
    }

    #[Test]
    public function it_says_a_list_can_be_deleted_only_when_the_product_did_not_supply_it(): void
    {
        $user = User::factory()->create();
        ValueList::factory()->supplied(ValueListEnum::Genders)->create([
            'account_id' => $user->account_id,
            'position' => 1,
        ]);
        ValueList::factory()->create([
            'account_id' => $user->account_id,
            'position' => 2,
        ]);

        $lists = new ValueListsViewModel(user: $user)->lists();

        $this->assertFalse($lists[0]['canBeDeleted']);
        $this->assertTrue($lists[1]['canBeDeleted']);
    }

    #[Test]
    public function it_leaves_out_the_lists_of_another_account(): void
    {
        $michael = User::factory()->create();
        $dwight = User::factory()->create();
        ValueList::factory()->create(['account_id' => $dwight->account_id]);

        $this->assertCount(0, new ValueListsViewModel(user: $michael)->lists());
    }

    #[Test]
    public function it_gives_the_values_of_a_list_in_order(): void
    {
        $user = User::factory()->create();
        $list = ValueList::factory()->create(['account_id' => $user->account_id]);
        ValueListItem::factory()->create([
            'account_id' => $user->account_id,
            'value_list_id' => $list->id,
            'label' => 'Receptionist',
            'position' => 2,
        ]);
        ValueListItem::factory()->create([
            'account_id' => $user->account_id,
            'value_list_id' => $list->id,
            'label' => 'Salesman',
            'position' => 1,
        ]);

        $values = new ValueListsViewModel(user: $user)->lists()[0]['values'];

        $this->assertSame('Salesman', $values[0]['label']);
        $this->assertSame('Receptionist', $values[1]['label']);
        $this->assertSame([1, true, false], [$values[0]['position'], $values[0]['isFirst'], $values[0]['isLast']]);
        $this->assertSame([2, false, true], [$values[1]['position'], $values[1]['isFirst'], $values[1]['isLast']]);
    }

    #[Test]
    public function it_counts_the_values_of_a_list(): void
    {
        $user = User::factory()->create();
        $empty = ValueList::factory()->create(['account_id' => $user->account_id, 'position' => 1]);
        $one = ValueList::factory()->create(['account_id' => $user->account_id, 'position' => 2]);
        $several = ValueList::factory()->create(['account_id' => $user->account_id, 'position' => 3]);

        ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $one->id]);
        ValueListItem::factory()->count(3)->create(['account_id' => $user->account_id, 'value_list_id' => $several->id]);

        $lists = new ValueListsViewModel(user: $user)->lists();

        $this->assertSame($empty->id, $lists[0]['id']);
        $this->assertSame('1 value', $lists[1]['countLabel']);
        $this->assertSame('3 values', $lists[2]['countLabel']);
    }

    #[Test]
    public function it_says_a_value_can_be_deleted_only_while_nothing_points_at_it(): void
    {
        $user = User::factory()->create();
        $list = ValueList::factory()->create(['account_id' => $user->account_id]);

        ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'position' => 1]);
        ValueListItem::factory()->used()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'position' => 2]);

        $values = new ValueListsViewModel(user: $user)->lists()[0]['values'];

        $this->assertTrue($values[0]['canBeDeleted']);
        $this->assertFalse($values[1]['canBeDeleted']);
    }

    #[Test]
    public function it_opens_only_the_value_being_renamed(): void
    {
        $user = User::factory()->create();
        $list = ValueList::factory()->create(['account_id' => $user->account_id]);

        $salesman = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'position' => 1]);
        ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'position' => 2]);

        $values = new ValueListsViewModel(user: $user, editingItem: $salesman)->lists()[0]['values'];

        $this->assertTrue($values[0]['isEditing']);
        $this->assertFalse($values[1]['isEditing']);
        $this->assertSame(route('settings.valueListItems.edit', $salesman->id), $values[0]['editUrl']);
    }

    #[Test]
    public function it_gives_each_country_its_code_and_the_label_the_account_wrote(): void
    {
        $user = User::factory()->create();
        $countries = ValueList::factory()->create(['account_id' => $user->account_id, 'key' => ValueListEnum::Countries->value]);
        ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $countries->id, 'label' => null, 'country_code' => 'LT', 'position' => 1]);
        ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $countries->id, 'label' => 'Schrute Farms', 'country_code' => null, 'position' => 2]);

        app()->setLocale('fr_FR');

        $values = new ValueListsViewModel(user: $user)->lists()[0]['values'];

        $this->assertSame(['Lituanie', 'LT', null], [$values[0]['label'], $values[0]['countryCode'], $values[0]['writtenLabel']]);
        $this->assertSame(['Schrute Farms', null, 'Schrute Farms'], [$values[1]['label'], $values[1]['countryCode'], $values[1]['writtenLabel']]);
    }

    #[Test]
    public function it_gives_each_currency_its_code_and_leaves_a_typed_one_without(): void
    {
        $user = User::factory()->create();
        $currencies = ValueList::factory()->create(['account_id' => $user->account_id, 'key' => ValueListEnum::Currencies->value]);
        ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $currencies->id, 'key' => 'usd', 'label' => null, 'label_translation_key' => 'US dollar (USD)', 'position' => 1]);
        ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $currencies->id, 'label' => null, 'currency_code' => 'IDR', 'position' => 2]);
        ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $currencies->id, 'label' => 'Schrute bucks', 'position' => 3]);

        $list = new ValueListsViewModel(user: $user)->lists()[0];

        $this->assertTrue($list['holdsCurrencies']);
        $this->assertFalse($list['holdsCountries']);
        $this->assertSame(
            [['US dollar (USD)', 'USD'], ['Indonesian Rupiah (IDR)', 'IDR'], ['Schrute bucks', null]],
            array_map(fn (array $value): array => [$value['label'], $value['currencyCode']], $list['values']),
        );
    }
}
