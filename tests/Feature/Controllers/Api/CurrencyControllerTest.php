<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Enums\CurrencyEnum;
use App\Enums\ValueListEnum;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CurrencyControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int|string, mixed> */
    private array $jsonStructure = ['code', 'name', 'position', 'value_list_item_id'];

    #[Test]
    public function it_lists_the_currencies_in_use_in_the_order_of_the_list_and_the_language_asked_for(): void
    {
        $user = User::factory()->create();
        $currencies = ValueList::factory()->supplied(ValueListEnum::Currencies)->create(['account_id' => $user->account_id]);
        $item = ['account_id' => $user->account_id, 'value_list_id' => $currencies->id];
        $rupiah = ValueListItem::factory()->create([...$item, 'label' => 'Rupiah', 'currency_code' => 'IDR', 'position' => 2]);
        $dollar = ValueListItem::factory()->supplied(CurrencyEnum::UsDollar)->create([...$item, 'position' => 1]);
        ValueListItem::factory()->supplied(CurrencyEnum::Euro)->disabled()->create([...$item, 'position' => 3]);
        ValueListItem::factory()->create([...$item, 'label' => 'Schrute bucks', 'position' => 4]);

        Sanctum::actingAs($user);

        $response = $this->json('GET', '/api/v1/currencies', [], ['Accept-Language' => 'fr']);

        $response->assertOk();
        $response->assertJsonStructure(['data' => ['*' => $this->jsonStructure]]);
        $response->assertJsonCount(2, 'data');
        $response->assertJsonPath('data.0', ['code' => 'usd', 'name' => 'Dollar américain (USD)', 'position' => 1, 'value_list_item_id' => $dollar->id]);
        $response->assertJsonPath('data.1', ['code' => 'idr', 'name' => 'Roupie indonésienne (IDR)', 'position' => 2, 'value_list_item_id' => $rupiah->id]);
    }

    #[Test]
    public function it_leaves_out_the_currencies_of_another_account(): void
    {
        $user = User::factory()->create();
        ValueListItem::factory()->create([
            'value_list_id' => ValueList::factory()->supplied(ValueListEnum::Currencies)->create()->id,
            'currency_code' => 'JPY',
        ]);

        Sanctum::actingAs($user);

        $this->json('GET', '/api/v1/currencies')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }
}
