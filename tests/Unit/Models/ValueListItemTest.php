<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Enums\PhoneLabelEnum;
use App\Models\ValueListItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ValueListItemTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_falls_back_to_its_translation_key_while_it_has_no_label(): void
    {
        $item = ValueListItem::factory()->supplied(PhoneLabelEnum::Mobile)->create();

        $this->assertNull($item->getRawOriginal('label'));
        $this->assertNotNull($item->label);
    }

    #[Test]
    public function it_reads_the_country_it_stands_for(): void
    {
        $supplied = ValueListItem::factory()->make(['key' => 'fr', 'country_code' => null]);
        $picked = ValueListItem::factory()->make(['key' => null, 'country_code' => 'jp']);
        $typed = ValueListItem::factory()->make(['key' => null, 'country_code' => null, 'label' => 'Kurdistan']);

        $this->assertEquals('FR', $supplied->countryCode());
        $this->assertEquals('JP', $picked->countryCode());
        $this->assertNull($typed->countryCode());
    }

    #[Test]
    public function it_reads_a_picked_country_in_the_language_of_the_reader(): void
    {
        $picked = ValueListItem::factory()->make(['label' => null, 'label_translation_key' => null, 'country_code' => 'LT']);
        $written = ValueListItem::factory()->make(['label' => 'Scranton Republic', 'country_code' => 'LT']);

        app()->setLocale('fr_FR');

        $this->assertEquals('Lituanie', $picked->label);
        $this->assertEquals('Scranton Republic', $written->label);
    }

    #[Test]
    public function it_reads_the_currency_it_stands_for(): void
    {
        $supplied = ValueListItem::factory()->make(['key' => 'usd', 'currency_code' => null]);
        $picked = ValueListItem::factory()->make(['key' => null, 'currency_code' => 'idr']);
        $typed = ValueListItem::factory()->make(['key' => null, 'currency_code' => null, 'label' => 'Schrute bucks']);

        $this->assertEquals('USD', $supplied->currencyCode());
        $this->assertEquals('IDR', $picked->currencyCode());
        $this->assertNull($typed->currencyCode());
    }

    #[Test]
    public function it_reads_a_picked_currency_with_its_code_in_the_language_of_the_reader(): void
    {
        $picked = ValueListItem::factory()->make(['key' => null, 'label' => null, 'label_translation_key' => null, 'currency_code' => 'IDR']);

        $this->assertEquals('Indonesian Rupiah (IDR)', $picked->label);

        app()->setLocale('fr_FR');

        $this->assertEquals('Roupie indonésienne (IDR)', $picked->label);
    }
}
