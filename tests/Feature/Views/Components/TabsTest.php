<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TabsTest extends TestCase
{
    #[Test]
    public function the_row_is_announced_as_a_list_of_tabs(): void
    {
        $this->blade('<x-tabs><x-tabs.item href="/general">General</x-tabs.item></x-tabs>')
            ->assertSee('role="tablist"', escape: false);
    }

    #[Test]
    public function a_column_of_tabs_says_it_runs_vertically(): void
    {
        $this->blade('<x-tabs orientation="vertical"><x-tabs.item>Timeline</x-tabs.item></x-tabs>')
            ->assertSee('aria-orientation="vertical"', escape: false);

        $this->blade('<x-tabs><x-tabs.item>Timeline</x-tabs.item></x-tabs>')
            ->assertDontSee('aria-orientation', escape: false);
    }

    #[Test]
    public function the_tab_you_are_on_says_so(): void
    {
        $rendered = $this->blade('<x-tabs.item href="/general" :selected="true">General</x-tabs.item>');

        $rendered->assertSee('aria-selected="true"', escape: false);
    }

    #[Test]
    public function it_is_a_link_when_the_page_has_a_url_and_a_button_otherwise(): void
    {
        $this->blade('<x-tabs.item href="/general">General</x-tabs.item>')
            ->assertSee('<a', escape: false)
            ->assertSee('href="/general"', escape: false);

        $this->blade('<x-tabs.item>General</x-tabs.item>')
            ->assertSee('<button', escape: false)
            ->assertSee('type="button"', escape: false);
    }

    #[Test]
    public function the_control_that_adds_a_tab_is_not_announced_as_one(): void
    {
        $rendered = $this->blade('<x-tabs.item action icon="plus">Add a page</x-tabs.item>');

        $rendered->assertSee('<button', escape: false);
        $rendered->assertDontSee('role="tab"', escape: false);
        $rendered->assertDontSee('aria-selected=', escape: false);
    }
}
