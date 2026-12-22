<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PaywallPromptTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_sends_the_reader_to_the_offers(): void
    {
        $this->blade('<x-paywall-prompt :message="$message" />', ['message' => 'At the ceiling.'])
            ->assertSee(route('settings.billing.index'), escape: false);
    }
}
