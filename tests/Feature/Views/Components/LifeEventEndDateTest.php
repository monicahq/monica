<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LifeEventEndDateTest extends TestCase
{
    #[Test]
    public function it_sends_the_end_date_and_names_every_control(): void
    {
        $view = $this->blade('<x-life-event-end-date id="trip-end" value="2026-12-22" />');

        $view->assertSee('name="ended_on" value="2026-12-22"', escape: false);
        $view->assertSee('for="trip-end"', escape: false);
        $view->assertSee('id="trip-end"', escape: false);
        $view->assertSee('Add an end date');
        $view->assertSee('aria-label="Remove the end date"', escape: false);
        $view->assertSee('aria-live="polite"', escape: false);
        $view->assertDontSee('aria-invalid', escape: false);
    }

    #[Test]
    public function it_ties_a_refusal_to_the_end_date(): void
    {
        $this->blade('<x-life-event-end-date id="trip-end" value="2026-12-18" :error="[\'Too early.\']" />')
            ->assertSee('aria-invalid="true"', escape: false)
            ->assertSee('aria-describedby="trip-end-error"', escape: false)
            ->assertSee('id="trip-end-error"', escape: false)
            ->assertSee('Too early.');
    }
}
