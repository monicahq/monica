<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ToasterTest extends TestCase
{
    #[Test]
    public function it_waits_while_it_is_pointed_at_or_holds_the_focus(): void
    {
        session()->flash('status', 'Dwight Schrute is written down.');

        $this->blade('<x-toaster />')
            ->assertSee('Dwight Schrute is written down.')
            ->assertSee('@pointerenter="if ($event.pointerType === \'mouse\') pause()"', escape: false)
            ->assertSee('@pointerleave="if (paused) resume()"', escape: false)
            ->assertSee('@focusin="pause()"', escape: false)
            ->assertSee('@focusout="if (paused) resume()"', escape: false)
            ->assertSee('aria-label="Dismiss"', escape: false);
    }
}
