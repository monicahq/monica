<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\IntegrationPayload;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

final class IntegrationPayloadTest extends TestCase
{
    #[Test]
    public function it_keeps_only_allowed_keys_whose_value_is_shaped_like_an_identifier(): void
    {
        $payload = IntegrationPayload::fromArguments([
            'vault' => '0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10',
            'contact' => 'Dwight Schrute',
            'page' => 2,
            'password' => 'bears-beets-battlestar',
            'notes' => 'Allergic to nothing but Toby',
            'fields' => [14 => 'Schrute Farms'],
        ]);

        $this->assertSame(['text' => '{"page":2,"vault":"0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10"}', 'truncated' => false], $payload);
    }

    #[Test]
    public function it_keeps_nothing_when_no_identifier_was_named(): void
    {
        $this->assertSame(['text' => null, 'truncated' => false], IntegrationPayload::fromArguments(['first_name' => 'Mose']));
    }

    #[Test]
    public function it_keeps_the_identifiers_of_a_route_and_its_paging_but_never_its_body(): void
    {
        $request = Request::create('/api/v1/vaults/0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10/contacts?page=3&search=Scranton', 'POST', ['first_name' => 'Mose']);
        $route = new Route(['POST'], 'api/v1/vaults/{vault}/contacts/{slug}', []);
        $route->bind($request);
        $route->setParameter('vault', '0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10');
        $route->setParameter('slug', 'regional-manager');

        $payload = IntegrationPayload::fromRoute($route, $request);

        $this->assertSame('{"vault":"0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10","page":"3"}', $payload['text']);
    }

    #[Test]
    public function it_names_the_fields_a_validation_refused_and_nothing_else(): void
    {
        $failure = ValidationException::withMessages([
            'happened_on' => 'The date 31/02/1978 is not valid.',
            'label' => 'Too long.',
        ]);

        $this->assertSame('happened_on, label', IntegrationPayload::refusedFields($failure));
        $this->assertNull(IntegrationPayload::refusedFields(new RuntimeException('Michael’s password is "Scott"')));
        $this->assertNull(IntegrationPayload::refusedFields(null));
    }

    #[Test]
    public function it_cuts_a_payload_that_is_too_long_and_says_so(): void
    {
        $request = Request::create('/api/v1/logs');
        $route = new Route(['GET'], 'api/v1/logs', []);
        $route->bind($request);

        for ($index = 0; $index < 1000; $index++) {
            $route->setParameter("record{$index}", '0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10');
        }

        $payload = IntegrationPayload::fromRoute($route, $request);

        $this->assertTrue($payload['truncated']);
        $this->assertSame(IntegrationPayload::MAXIMUM_BYTES, strlen((string) $payload['text']));
    }
}
