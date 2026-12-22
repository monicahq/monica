<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Mcp;

use App\Enums\FieldTypeEnum;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactResolutionToolTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_mirrors_rest_and_does_not_record_successful_or_failed_calls(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $field = Field::factory()->create(['account_id' => $user->account_id, 'type' => FieldTypeEnum::Email]);
        FieldValue::factory()->create(['valuable_id' => $contact->id, 'field_id' => $field->id, 'value_string' => 'test@example.com']);
        $this->withToken($user->createToken('Resolver')->plainTextToken);
        $input = ['type' => 'email', 'value' => ' TEST@example.com '];

        $rest = $this->postJson("/api/v1/vaults/{$vault->uuid}/contacts/resolve", $input)->assertOk()->json();
        $answer = $this->postJson('/mcp', $this->toolRequest($vault, $input))->assertOk();

        $this->assertSame($rest, json_decode($answer->json('result.content.0.text'), true));
        $this->postJson('/mcp', $this->toolRequest(Vault::factory()->create(), $input))
            ->assertOk()->assertJsonPath('result.isError', true);
        $this->postJson('/mcp', $this->toolRequest($vault, ['type' => 'phone', 'value' => '4165550123']))
            ->assertOk()->assertJsonPath('result.isError', true);
        $this->assertDatabaseCount('integration_calls', 0);
    }

    /** @param array<string, string> $input */
    private function toolRequest(Vault $vault, array $input): array
    {
        return [
            'jsonrpc' => '2.0',
            'id' => 42,
            'method' => 'tools/call',
            'params' => ['name' => 'resolve-contact', 'arguments' => ['vault' => $vault->uuid, ...$input]],
        ];
    }
}
