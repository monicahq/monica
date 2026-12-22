<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Octane;

use App\Enums\LogSourceEnum;
use App\Models\Log;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Concerns\RunsRequestsOnOneWorker;
use Tests\TestCase;

final class McpIsolationTest extends TestCase
{
    use RefreshDatabase;
    use RunsRequestsOnOneWorker;

    #[Test]
    public function it_reaches_only_the_records_of_the_account_the_assistant_acts_for(): void
    {
        $pam = User::factory()->create();
        $angela = User::factory()->create();
        Vault::factory()->create(['account_id' => $pam->account_id, 'name' => 'Pratt Institute']);
        Vault::factory()->create(['account_id' => $angela->account_id, 'name' => 'Party Planning Committee']);

        $this->onWorker($this->apiRequest($pam->createToken('Pam’s phone')->plainTextToken, 'api/v1/vaults'))
            ->assertOk()->assertSee('Pratt Institute')->assertDontSee('Party Planning Committee');

        $this->onWorker($this->toolCall($angela->createToken('Assistant')->plainTextToken, 'list-vaults'))
            ->assertOk()->assertSee('Party Planning Committee')->assertDontSee('Pratt Institute');
    }

    #[Test]
    public function it_records_where_each_change_came_from(): void
    {
        $pam = User::factory()->create();
        $angela = User::factory()->create();

        $this->onWorker($this->toolCall($angela->createToken('Assistant')->plainTextToken, 'create-location', ['name' => 'Accounting']))
            ->assertOk()->assertJsonPath('result.isError', false);
        $this->onWorker($this->apiRequest($pam->createToken('Pam’s phone')->plainTextToken, 'api/v1/locations', 'POST', ['name' => 'Pratt Institute']))
            ->assertCreated();

        $this->assertSame(LogSourceEnum::Mcp, Log::query()->where('account_id', $angela->account_id)->latest('id')->firstOrFail()->source);
        $this->assertSame(LogSourceEnum::Api, Log::query()->where('account_id', $pam->account_id)->latest('id')->firstOrFail()->source);
    }

    #[Test]
    public function it_leaves_the_next_request_its_own_page_number(): void
    {
        $angela = User::factory()->create();
        Vault::factory()->count(3)->create(['account_id' => $angela->account_id]);
        $token = $angela->createToken('Assistant')->plainTextToken;

        $this->onWorker($this->toolCall($token, 'list-vaults', ['page' => 3, 'per_page' => 1]))->assertOk()->assertJsonPath('result.isError', false);

        $this->onWorker($this->apiRequest($token, 'api/v1/vaults?per_page=1&page=2'))->assertOk()->assertJsonPath('meta.page', 2);
    }

    /** @param array<string, mixed> $arguments */
    private function toolCall(string $token, string $tool, array $arguments = []): Request
    {
        return $this->apiRequest($token, 'mcp', 'POST', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'tools/call',
            'params' => ['name' => $tool, 'arguments' => (object) $arguments],
        ]);
    }
}
