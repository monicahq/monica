<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\ContactResolutionPrivacy;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\Test;
use Sentry\Event;
use Tests\TestCase;

final class ContactResolutionPrivacyTest extends TestCase
{
    #[Test]
    public function it_protects_rest_aliases_and_nested_mcp_resolution_calls(): void
    {
        foreach (['/api/vaults/vault/contacts/resolve', '/api/v1/vaults/vault/contacts/resolve'] as $path) {
            $this->assertTrue(ContactResolutionPrivacy::protects(Request::create($path, 'POST')));
        }

        $call = ['params' => ['name' => 'resolve-contact', 'arguments' => ['value' => 'test@example.com']]];
        $request = Request::create('/mcp', 'POST', server: ['CONTENT_TYPE' => 'application/json'], content: json_encode([$call], JSON_THROW_ON_ERROR));
        $this->app->instance('request', $request);

        $this->assertTrue(ContactResolutionPrivacy::protects($request));
        $this->assertNull(ContactResolutionPrivacy::filterSentry(Event::createEvent()));
        $this->assertFalse(ContactResolutionPrivacy::protects(Request::create('/api/v1/vaults/vault/contacts', 'POST')));
    }
}
