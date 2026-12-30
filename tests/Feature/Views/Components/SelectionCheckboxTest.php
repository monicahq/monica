<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SelectionCheckboxTest extends TestCase
{
    #[Test]
    public function it_is_a_real_checkbox_named_by_its_label(): void
    {
        $this->blade('<x-selection-checkbox label="Select Jim Halpert" data-contact-uuid="jim" />')
            ->assertSee('type="checkbox"', escape: false)
            ->assertSee('aria-label="Select Jim Halpert"', escape: false)
            ->assertSee('data-contact-uuid="jim"', escape: false)
            ->assertDontSee('role="checkbox"', escape: false);
    }
}
