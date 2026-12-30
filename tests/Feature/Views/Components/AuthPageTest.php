<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AuthPageTest extends TestCase
{
    #[Test]
    public function it_links_a_visitor_to_the_documentation(): void
    {
        $this->blade('<x-auth-page title="Sign in">Welcome back, Dwight.</x-auth-page>')
            ->assertSee('href="'.route('docs.index').'"', escape: false)
            ->assertSee('Docs', escape: false);
    }
}
