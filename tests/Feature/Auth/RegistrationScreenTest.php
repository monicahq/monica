<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RegistrationScreenTest extends TestCase
{
    use RefreshDatabase;

    private function secure(): self
    {
        URL::forceScheme('https');

        return $this;
    }

    #[Test]
    public function it_can_post_to_either_route(): void
    {
        $html = str_replace('\\', '', $this->secure()->get(route('auth.register.new'))->getContent());

        $this->assertStringContainsString(route('auth.registerPasskey.create'), $html);
        $this->assertStringContainsString(route('auth.register.create'), $html);
    }
}
