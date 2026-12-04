<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use App\Enums\CurrencyEnum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CurrencyPickerTest extends TestCase
{
    #[Test]
    public function it_offers_every_currency_as_an_option_named_in_full(): void
    {
        $rendered = $this->blade('<x-currency-picker id="currency" label="Currency" />');

        $rendered->assertSee('role="listbox"', escape: false);
        $rendered->assertSee('aria-haspopup="listbox"', escape: false);
        $rendered->assertSee('aria-expanded="false"', escape: false);
        $rendered->assertSee('aria-labelledby="currency-label currency"', escape: false);
        $this->assertSame(count(CurrencyEnum::cases()), mb_substr_count((string) $rendered, 'role="option"'));
    }

    #[Test]
    public function it_marks_the_chosen_currency_and_submits_it(): void
    {
        $rendered = $this->blade(
            '<x-currency-picker id="tx-currency" name="currency" label="Currency" :value="$value" />',
            ['value' => CurrencyEnum::SwissFranc],
        );

        $rendered->assertSee('name="currency"', escape: false);
        $rendered->assertSee('value="chf"', escape: false);
        $this->assertSame(1, mb_substr_count((string) $rendered, 'aria-selected="true"'));
    }

    #[Test]
    public function it_points_the_control_at_its_error_without_a_state_its_role_does_not_carry(): void
    {
        $this->blade('<x-currency-picker id="currency" label="Currency" error="Choose the currency of these amounts." />')
            ->assertSee('aria-describedby="currency-error"', escape: false)
            ->assertSee('Choose the currency of these amounts.')
            ->assertDontSee('aria-invalid', escape: false);
    }
}
