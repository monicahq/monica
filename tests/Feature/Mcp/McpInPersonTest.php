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

final class McpInPersonTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_keeps_false_and_clears_with_null_when_an_assistant_sets_the_default_mode_of_a_type(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = LifeEventCategory::factory()->create(['account_id' => $user->account_id]);
        $type = LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $category->id, 'is_in_person' => true]);
        $token = $user->createToken('Assistant')->plainTextToken;

        $call = fn (array $arguments) => $this->withToken($token)->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'tools/call',
            'params' => ['name' => 'update-life-event-type', 'arguments' => ['life_event_type' => $type->uuid, ...$arguments]],
        ])->assertOk()->assertJsonPath('result.isError', false);

        $call(['name' => 'Dinner']);
        $this->assertTrue($type->refresh()->is_in_person);

        $call(['is_in_person' => false]);
        $this->assertFalse($type->refresh()->is_in_person);

        $call(['is_in_person' => null]);
        $this->assertNull($type->refresh()->is_in_person);
    }
}
