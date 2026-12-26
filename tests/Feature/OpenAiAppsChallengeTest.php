<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class OpenAiAppsChallengeTest extends TestCase
{
    #[Test]
    public function it_answers_the_challenge_with_the_configured_token(): void
    {
        config(['services.openai.apps_challenge_token' => 'dunder-mifflin-paper']);

        $response = $this->get('/.well-known/openai-apps-challenge');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $this->assertSame('dunder-mifflin-paper', $response->getContent());
    }

    #[Test]
    public function it_answers_not_found_when_no_token_is_configured(): void
    {
        config(['services.openai.apps_challenge_token' => null]);

        $this->get('/.well-known/openai-apps-challenge')->assertNotFound();
    }
}
