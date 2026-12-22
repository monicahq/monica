<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class BackLinkTest extends TestCase
{
    #[Test]
    public function it_is_followed_without_a_full_page_load(): void
    {
        $this->blade('<x-back-link href="/settings">Back</x-back-link>')
            ->assertSee('data-turbo="true"', escape: false);
    }
}
