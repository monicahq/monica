<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Mcp;

use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class McpLifeEventTypeFieldsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_refuses_an_inverted_number_range_as_a_validation_error(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = LifeEventCategory::factory()->create(['account_id' => $user->account_id]);
        $type = LifeEventType::factory()->create([
            'account_id' => $user->account_id,
            'life_event_category_id' => $category->id,
        ]);

        $response = $this->withToken($user->createToken('Field layout bot')->plainTextToken)->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'tools/call',
            'params' => [
                'name' => 'replace-life-event-type-fields',
                'arguments' => [
                    'life_event_type' => $type->uuid,
                    'fields' => [[
                        'label' => 'Pain',
                        'type' => 'number',
                        'settings' => ['min' => '10', 'max' => '5'],
                    ]],
                ],
            ],
        ]);

        $response->assertOk()->assertJsonPath('result.isError', true);
        $this->assertStringContainsString('largest', mb_strtolower((string) $response->json('result.content.0.text')));
        $this->assertDatabaseMissing('fields', ['label' => 'Pain']);
    }
}
