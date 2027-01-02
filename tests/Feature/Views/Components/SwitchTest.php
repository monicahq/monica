<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SwitchTest extends TestCase
{
    #[Test]
    public function it_is_a_checkbox_announced_as_a_switch(): void
    {
        $rendered = $this->blade('<label for="user-was-there">I was there <x-switch id="user-was-there" name="user_was_there" size="small" tone="success" /></label>');

        $rendered->assertSee('type="checkbox"', escape: false);
        $rendered->assertSee('role="switch"', escape: false);
        $rendered->assertSee('id="user-was-there"', escape: false);
        $rendered->assertSee('name="user_was_there"', escape: false);
        $this->assertDoesNotMatchRegularExpression('/<input[^>]*\schecked\s/', (string) $rendered);
    }

    #[Test]
    public function it_starts_on_when_asked(): void
    {
        $rendered = $this->blade('<x-switch id="user-was-there" :checked="true" />');

        $this->assertMatchesRegularExpression('/<input[^>]*\schecked\s/', (string) $rendered);
    }
}
