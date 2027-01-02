<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MeterTest extends TestCase
{
    #[Test]
    public function it_gives_its_value_and_its_name_to_assistive_technologies(): void
    {
        $view = $this->blade('<x-meter :value="45" label="Microchip" />');

        $view->assertSee('role="meter"', false);
        $view->assertSee('aria-valuenow="45"', false);
        $view->assertSee('aria-label="Microchip"', false);
    }

    #[Test]
    public function it_keeps_its_value_between_zero_and_one_hundred(): void
    {
        $view = $this->blade('<x-meter :value="140" label="Birth date" />');

        $view->assertSee('aria-valuenow="100"', false);
    }
}
