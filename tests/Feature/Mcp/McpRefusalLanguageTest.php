<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Mcp;

use App\Models\Possession;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class McpRefusalLanguageTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_refuses_in_the_language_the_caller_announces(): void
    {
        $user = User::factory()->create();
        $key = $user->createToken('Dundie awards bot');
        $unreachable = Vault::factory()->create();

        $response = $this->withToken($key->plainTextToken)
            ->withHeader('Accept-Language', 'fr-FR')
            ->postJson('/mcp', $this->askFor($unreachable->uuid));

        $response->assertOk();

        $english = $this->withToken($key->plainTextToken)
            ->withHeader('Accept-Language', 'en')
            ->postJson('/mcp', $this->askFor($unreachable->uuid));

        $this->assertNotSame($english->getContent(), $response->getContent());
    }

    #[Test]
    public function it_refuses_in_english_when_nothing_asks_for_another_language(): void
    {
        $user = User::factory()->create();
        $key = $user->createToken('Dundie awards bot');
        $unreachable = Vault::factory()->create();

        $response = $this->withToken($key->plainTextToken)
            ->postJson('/mcp', $this->askFor($unreachable->uuid));

        $response->assertOk();
    }

    #[Test]
    public function it_relays_the_possession_field_refusal_for_a_non_uuid_key(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $possession = Possession::factory()->create(['vault_id' => $vault->id]);
        $key = $user->createToken('Dundie awards bot');

        $response = $this->withToken($key->plainTextToken)->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'tools/call',
            'params' => [
                'name' => 'set-possession-values',
                'arguments' => [
                    'vault' => $vault->uuid,
                    'possession' => $possession->uuid,
                    'values' => ['not-a-uuid' => 'Apple'],
                ],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('result.isError', true)
            ->assertJsonPath('result.content.0.text', 'This field is not a field of the type of this possession.');
    }

    /** @return array<string, mixed> */
    private function askFor(string $vault): array
    {
        return [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'tools/call',
            'params' => ['name' => 'list-contacts', 'arguments' => ['vault' => $vault]],
        ];
    }
}
