<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CurrencyPickerTest extends TestCase
{
    private const array OPTIONS = [
        ['value' => 'usd', 'code' => 'USD', 'name' => 'US dollar', 'flag' => 'us'],
        ['value' => 'chf', 'code' => 'CHF', 'name' => 'Swiss franc', 'flag' => 'ch'],
        ['value' => 'idr', 'code' => 'IDR', 'name' => 'Indonesian Rupiah (IDR)', 'flag' => null],
    ];

    #[Test]
    public function it_offers_every_currency_it_is_given_as_an_option_named_in_full(): void
    {
        $rendered = $this->blade('<x-currency-picker id="currency" label="Currency" :options="$options" />', ['options' => self::OPTIONS]);

        $rendered->assertSee('role="listbox"', escape: false);
        $rendered->assertSee('aria-haspopup="listbox"', escape: false);
        $rendered->assertSee('aria-expanded="false"', escape: false);
        $rendered->assertSee('aria-labelledby="currency-label currency"', escape: false);
        $rendered->assertSee('Indonesian Rupiah (IDR)');
        $this->assertSame(3, mb_substr_count((string) $rendered, 'role="option"'));
    }

    #[Test]
    public function it_marks_the_chosen_currency_and_submits_it(): void
    {
        $rendered = $this->blade(
            '<x-currency-picker id="tx-currency" name="currency" label="Currency" :options="$options" :value="$value" />',
            ['options' => self::OPTIONS, 'value' => 'chf'],
        );

        $rendered->assertSee('name="currency"', escape: false);
        $rendered->assertSee('value="chf"', escape: false);
        $this->assertSame(1, mb_substr_count((string) $rendered, 'aria-selected="true"'));
    }

    #[Test]
    public function it_points_the_control_at_its_error_without_a_state_its_role_does_not_carry(): void
    {
        $this->blade(
            '<x-currency-picker id="currency" label="Currency" :options="$options" error="Choose the currency of these amounts." />',
            ['options' => self::OPTIONS],
        )
            ->assertSee('aria-describedby="currency-error"', escape: false)
            ->assertSee('Choose the currency of these amounts.')
            ->assertDontSee('aria-invalid', escape: false);
    }

    #[Test]
    public function it_sends_somebody_with_no_currency_in_use_to_their_value_lists(): void
    {
        $rendered = $this->blade('<x-currency-picker id="currency" name="currency" label="Currency" :options="[]" />');

        $rendered->assertSee('Your Currencies list holds no currency in use.');
        $rendered->assertSee(route('settings.valueLists.index'), escape: false);
        $rendered->assertSee('name="currency" value=""', escape: false);
        $rendered->assertDontSee('role="listbox"', escape: false);
    }
}
