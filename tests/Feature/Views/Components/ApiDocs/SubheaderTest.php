<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components\ApiDocs;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SubheaderTest extends TestCase
{
    #[Test]
    public function it_offers_the_way_to_get_a_key(): void
    {
        $this->blade('<x-api-docs.subheader />')
            ->assertSee(route('settings.security.index'), escape: false);
    }
}
