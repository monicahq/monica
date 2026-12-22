<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\CurrencyEnum;
use App\Enums\ValueListEnum;
use App\Helpers\CurrencyCodes;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CurrencyCodesTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_knows_the_current_currencies_of_the_standard_and_nothing_else(): void
    {
        $known = CurrencyCodes::known();

        $this->assertCount(177, $known);
        $this->assertContains('IDR', $known);
        $this->assertContains('JPY', $known);
        $this->assertNotContains('FRF', $known);
        $this->assertNotContains('XTS', $known);
        $this->assertNotContains('XXX', $known);
    }

    #[Test]
    public function it_lists_every_currency_named_and_sorted_in_a_language(): void
    {
        $currencies = CurrencyCodes::all('fr_FR');
        $names = array_values($currencies);

        $this->assertCount(177, $currencies);
        $this->assertEquals('Roupie indonésienne', $currencies['IDR']);
        $this->assertLessThan(array_search('Euro', $names, true), array_search('Dollar des États-Unis', $names, true));
    }

    #[Test]
    public function it_names_one_currency_in_a_language_and_falls_back_to_its_code(): void
    {
        $this->assertEquals('Indonesian Rupiah', CurrencyCodes::nameOf(code: 'idr', locale: 'en'));
        $this->assertEquals('XAD', CurrencyCodes::nameOf(code: 'XAD', locale: 'en'));
        $this->assertNull(CurrencyCodes::nameOf(code: 'FRF', locale: 'en'));
    }

    #[Test]
    public function it_offers_the_active_currencies_of_the_list_in_its_order(): void
    {
        $user = $this->scrantonCurrencies();

        $this->assertSame(['usd', 'idr'], CurrencyCodes::offeredTo($user->account_id));
    }

    #[Test]
    public function it_keeps_the_currency_a_record_already_holds_at_the_end(): void
    {
        $user = $this->scrantonCurrencies();

        $this->assertSame(['usd', 'idr', 'eur'], CurrencyCodes::offeredTo($user->account_id, kept: 'EUR'));
        $this->assertSame(['usd', 'idr'], CurrencyCodes::offeredTo($user->account_id, kept: 'idr'));
    }

    #[Test]
    public function it_takes_an_offered_code_in_lower_case_and_nothing_for_an_empty_one(): void
    {
        $user = $this->scrantonCurrencies();

        $this->assertSame('idr', CurrencyCodes::takeOffered(accountId: $user->account_id, code: ' IDR ', kept: null, field: 'currency'));
        $this->assertSame('eur', CurrencyCodes::takeOffered(accountId: $user->account_id, code: 'eur', kept: 'eur', field: 'currency'));
        $this->assertNull(CurrencyCodes::takeOffered(accountId: $user->account_id, code: '', kept: null, field: 'currency'));
    }

    #[Test]
    public function it_refuses_a_currency_the_account_does_not_offer_on_the_named_field(): void
    {
        $user = $this->scrantonCurrencies();

        try {
            CurrencyCodes::takeOffered(accountId: $user->account_id, code: 'jpy', kept: null, field: 'deposit_currency');
            $this->fail('A currency the account does not offer was taken.');
        } catch (ValidationException $e) {
            $this->assertSame(['deposit_currency' => ['Pick one of the currencies of your Currencies list.']], $e->errors());
        }
    }

    #[Test]
    public function it_offers_localized_names_without_repeating_the_currency_code(): void
    {
        app()->setLocale('fr_FR');
        $user = $this->scrantonCurrencies();

        $options = CurrencyCodes::pickerOptions($user->account_id, kept: 'XAD');

        $this->assertSame([
            ['value' => 'usd', 'code' => 'USD', 'name' => 'Dollar des États-Unis'],
            ['value' => 'idr', 'code' => 'IDR', 'name' => 'Roupie indonésienne'],
            ['value' => 'xad', 'code' => 'XAD', 'name' => null],
        ], $options);
    }

    private function scrantonCurrencies(): User
    {
        $user = User::factory()->create();
        $list = ValueList::factory()->supplied(ValueListEnum::Currencies)->create(['account_id' => $user->account_id]);
        $item = ['account_id' => $user->account_id, 'value_list_id' => $list->id];

        ValueListItem::factory()->create([...$item, 'label' => 'Rupiah', 'currency_code' => 'IDR', 'position' => 2]);
        ValueListItem::factory()->supplied(CurrencyEnum::UsDollar)->create([...$item, 'position' => 1]);
        ValueListItem::factory()->supplied(CurrencyEnum::Euro)->disabled()->create([...$item, 'position' => 3]);
        ValueListItem::factory()->create([...$item, 'label' => 'Schrute bucks', 'position' => 4]);

        $elsewhere = User::factory()->create();
        $theirs = ValueList::factory()->supplied(ValueListEnum::Currencies)->create(['account_id' => $elsewhere->account_id]);
        ValueListItem::factory()->create(['account_id' => $elsewhere->account_id, 'value_list_id' => $theirs->id, 'currency_code' => 'JPY']);

        return $user;
    }
}
