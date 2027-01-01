<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class IconButtonTest extends TestCase
{
    #[Test]
    public function it_draws_a_button_when_it_is_given_nowhere_to_go(): void
    {
        $rendered = $this->blade('<x-icon-button icon="check" :label="__(\'I am done with this one\')" />');

        $rendered->assertSee('<button', escape: false);
        $rendered->assertSee('type="button"', escape: false);
        $rendered->assertDontSee('<a href', escape: false);
    }

    #[Test]
    public function it_draws_a_link_when_it_is_given_somewhere_to_go(): void
    {
        $rendered = $this->blade('<x-icon-button href="/somewhere" icon="reminder" :label="__(\'Open this reminder\')" />');

        $rendered->assertSee('<a href="/somewhere"', escape: false);
        $rendered->assertDontSee('<button', escape: false);
    }

    #[Test]
    public function it_submits_a_form_when_it_is_asked_to(): void
    {
        $this->blade('<x-icon-button type="submit" icon="mail" label="Send it to me now" />')
            ->assertSee('type="submit"', escape: false);
    }

    #[Test]
    public function its_words_sit_above_the_button_where_no_panel_can_hide_them(): void
    {
        $rendered = $this->blade('<x-icon-button icon="check" label="I am done with this one" />');

        $rendered->assertSee('x-ref="trigger"', escape: false)
            ->assertSee('x-anchor.fixed.top.offset.6="shown && $refs.trigger"', escape: false);
    }

    #[Test]
    public function its_words_sit_at_the_end_of_the_button_when_it_is_asked_to(): void
    {
        $this->blade('<x-icon-button icon="check" label="I am done with this one" align="right" />')
            ->assertSee('x-anchor.fixed.top-end.offset.6="shown && $refs.trigger"', escape: false);
    }
}
