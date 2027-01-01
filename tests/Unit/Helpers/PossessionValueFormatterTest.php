<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\NumberFormatEnum;
use App\Helpers\PossessionValueFormatter;
use App\Models\Possession;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PossessionValueFormatterTest extends TestCase
{
    #[Test]
    public function it_places_the_symbol_the_english_way_with_the_separators_of_the_person(): void
    {
        app()->setLocale('en');
        $user = new User(['number_format' => NumberFormatEnum::CommaAndDot]);

        $formatter = new PossessionValueFormatter(user: $user);

        $this->assertSame('€18,400', $formatter->formatExact('18400.00', 'eur'));
    }

    #[Test]
    public function it_places_the_symbol_the_french_way_with_the_separators_of_the_person(): void
    {
        app()->setLocale('fr_FR');
        $user = new User(['number_format' => NumberFormatEnum::DotAndComma]);

        $formatter = new PossessionValueFormatter(user: $user);

        $this->assertSame("18.400\u{00A0}€", $formatter->formatExact('18400.00', 'eur'));
    }

    #[Test]
    public function it_writes_persian_amounts_in_western_digits(): void
    {
        app()->setLocale('fa_IR');
        $user = new User(['number_format' => NumberFormatEnum::CommaAndDot]);

        $formatter = new PossessionValueFormatter(user: $user);

        $this->assertStringContainsString('18,400', $formatter->formatExact('18400.00', 'eur'));
    }

    #[Test]
    public function it_writes_no_separator_when_the_person_asked_for_none(): void
    {
        app()->setLocale('en');
        $user = new User(['number_format' => NumberFormatEnum::NoSeparator]);

        $formatter = new PossessionValueFormatter(user: $user);

        $this->assertSame('€18400', $formatter->formatExact('18400.00', 'eur'));
    }

    #[Test]
    public function it_writes_a_dash_without_an_amount_or_a_currency(): void
    {
        $formatter = new PossessionValueFormatter(user: new User);

        $this->assertSame('—', $formatter->formatExact(null, 'eur'));
        $this->assertSame('—', $formatter->formatExact('2100.00', null));
    }

    #[Test]
    public function it_adds_values_per_currency_and_never_across_them(): void
    {
        app()->setLocale('en');
        $user = new User(['number_format' => NumberFormatEnum::CommaAndDot]);

        $total = new PossessionValueFormatter(user: $user)->total([
            new Possession(['declared_value' => '18400.00', 'declared_value_currency' => 'eur']),
            new Possession(['declared_value' => '2100.00', 'declared_value_currency' => 'eur']),
            new Possession(['declared_value' => '950.00', 'declared_value_currency' => 'usd']),
            new Possession(['declared_value' => null, 'declared_value_currency' => null]),
        ]);

        $this->assertSame('€20,500, $950', $total);
    }

    #[Test]
    public function it_keeps_the_cents_of_a_total_and_drops_them_from_a_round_one(): void
    {
        app()->setLocale('en');
        $user = User::factory()->make(['account_id' => null, 'number_format' => NumberFormatEnum::CommaAndDot]);
        $formatter = new PossessionValueFormatter(user: $user);
        $possessions = Possession::factory()->state([
            'vault_id' => null,
            'account_id' => null,
            'possession_type_id' => null,
            'declared_value_currency' => 'gbp',
        ]);

        $this->assertSame('£7.50', $formatter->total($possessions->count(3)->make(['declared_value' => '2.50'])));
        $this->assertSame('£3', $formatter->total($possessions->count(2)->make(['declared_value' => '1.50'])));
    }

    #[Test]
    public function it_writes_a_dash_when_nothing_carries_a_value(): void
    {
        $total = new PossessionValueFormatter(user: new User)->total([
            new Possession(['declared_value' => null]),
        ]);

        $this->assertSame('—', $total);
    }

    #[Test]
    public function it_keeps_the_cents_of_a_price_and_drops_them_from_a_round_one(): void
    {
        app()->setLocale('en');
        $formatter = new PossessionValueFormatter(user: new User(['number_format' => NumberFormatEnum::CommaAndDot]));

        $this->assertSame('$49.20', $formatter->formatExact('49.20', 'usd'));
        $this->assertSame('$1,450', $formatter->formatExact('1450.00', 'usd'));
        $this->assertSame('—', $formatter->formatExact(null, 'usd'));
    }

    #[Test]
    public function it_writes_as_many_decimals_as_the_currency_has_minor_units(): void
    {
        app()->setLocale('en');
        $formatter = new PossessionValueFormatter(user: new User(['number_format' => NumberFormatEnum::CommaAndDot]));

        $this->assertSame('¥1,500', $formatter->formatExact('1500.50', 'jpy'));
        $this->assertSame("KWD\u{00A0}2.500", $formatter->formatExact('2.50', 'kwd'));
        $this->assertSame("KWD\u{00A0}2", $formatter->formatExact('2.00', 'kwd'));
        $this->assertSame('£2.50', $formatter->formatExact('2.5', 'gbp'));
    }

    #[Test]
    public function it_writes_a_round_amount_whole_however_it_is_stored(): void
    {
        app()->setLocale('en');
        $formatter = new PossessionValueFormatter(user: new User(['number_format' => NumberFormatEnum::CommaAndDot]));

        $this->assertSame('£50', $formatter->formatExact('50', 'gbp'));
        $this->assertSame('£50', $formatter->formatExact('50.00', 'gbp'));
        $this->assertSame('£50', $formatter->formatExact('50.0000', 'gbp'));
        $this->assertSame('¥1,500', $formatter->formatExact('1500', 'jpy'));
    }

    #[Test]
    public function it_writes_a_total_with_the_minor_units_of_its_currency(): void
    {
        app()->setLocale('en');
        $user = new User(['number_format' => NumberFormatEnum::CommaAndDot]);

        $total = new PossessionValueFormatter(user: $user)->total([
            new Possession(['declared_value' => '2.50', 'declared_value_currency' => 'kwd']),
            new Possession(['declared_value' => '2.50', 'declared_value_currency' => 'kwd']),
            new Possession(['declared_value' => '2.50', 'declared_value_currency' => 'kwd']),
            new Possession(['declared_value' => '1500', 'declared_value_currency' => 'jpy']),
            new Possession(['declared_value' => '1500', 'declared_value_currency' => 'jpy']),
        ]);

        $this->assertSame("¥3,000, KWD\u{00A0}7.500", $total);
    }
}
