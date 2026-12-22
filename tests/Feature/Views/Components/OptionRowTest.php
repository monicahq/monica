<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class OptionRowTest extends TestCase
{
    #[Test]
    public function it_makes_the_whole_row_the_target_of_the_option_it_carries(): void
    {
        $rendered = $this->blade('<x-option-row id="diet-vegetarian" name="diet" value="7">Vegetarian</x-option-row>');

        $rendered->assertSee('for="diet-vegetarian"', escape: false);
        $rendered->assertSee('name="diet"', escape: false);
        $rendered->assertSee('value="7"', escape: false);
        $rendered->assertSee('Vegetarian', escape: false);
    }
}
