<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\IntegrationCall;
use App\Models\Log;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Pennant\Feature;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class IntegrationCallControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'type',
        'id',
        'attributes' => [
            'protocol',
            'started_at_in_milliseconds',
            'duration_in_milliseconds',
            'connection' => ['type', 'id', 'name', 'connected', 'client'],
            'operation_name',
            'operation',
            'result',
            'http',
            'error',
            'vault',
            'subject',
            'parameters',
            'parameters_truncated',
            'external_request_id',
            'ip_address',
        ],
        'links' => ['self'],
    ];

    #[Test]
    public function it_lists_the_requests_of_every_protocol_newest_first_itself_included_and_leaves_out_another_account(): void
    {
        $jim = User::factory()->create();
        $michael = User::factory()->create();

        IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'started_at' => now()->subHour()]);
        IntegrationCall::factory()->overRest()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'started_at' => now()]);
        IntegrationCall::factory()->create(['account_id' => $michael->account_id, 'user_id' => $michael->id]);

        Sanctum::actingAs($jim);

        $this->json('GET', '/api/v1/integration-calls')
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => $this->jsonStructure], 'meta' => ['page', 'per_page', 'total']])
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('data.0.attributes.operation_name', 'api.v1.integrationCalls')
            ->assertJsonPath('data.1.attributes.protocol', 'rest')
            ->assertJsonPath('data.1.attributes.http.method', 'GET')
            ->assertJsonPath('data.2.attributes.protocol', 'mcp')
            ->assertJsonPath('data.2.attributes.parameters', IntegrationCall::query()->where('account_id', $jim->account_id)->where('protocol', 'mcp')->sole()->parameters)
            ->assertJsonPath('meta.total', 3);
    }

    #[Test]
    public function it_narrows_the_list_with_the_same_filters_as_the_screen(): void
    {
        $jim = User::factory()->create();

        IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id]);
        IntegrationCall::factory()->overRest()->refused()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id]);

        Sanctum::actingAs($jim);

        $this->json('GET', '/api/v1/integration-calls?protocol=rest&result=refused&operation=read&period=week')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.attributes.result', 'refused');
    }

    #[Test]
    public function it_refuses_a_filter_it_does_not_know(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', '/api/v1/integration-calls?period=forever&protocol=fax&connection=fax:1&operation=shred&result=lost')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['period', 'protocol', 'connection', 'operation', 'result']);
    }

    #[Test]
    public function it_shows_one_request_with_the_refused_fields_and_the_journal_entries_it_caused(): void
    {
        $jim = User::factory()->create();
        $call = IntegrationCall::factory()->invalidParameters()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id]);
        $log = Log::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'integration_call_id' => $call->id]);

        Sanctum::actingAs($jim);

        $this->json('GET', "/api/v1/integration-calls/{$call->uuid}")
            ->assertOk()
            ->assertJsonStructure(['data' => $this->jsonStructure])
            ->assertJsonPath('data.id', $call->uuid)
            ->assertJsonPath('data.attributes.error.fields', ['happened_on'])
            ->assertJsonPath('data.attributes.logs.0.id', (string) $log->id);
    }

    #[Test]
    public function it_answers_not_found_for_a_request_of_another_account(): void
    {
        $michael = User::factory()->create();
        $call = IntegrationCall::factory()->create(['account_id' => $michael->account_id, 'user_id' => $michael->id]);

        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', "/api/v1/integration-calls/{$call->uuid}")->assertNotFound();
    }

    #[Test]
    public function it_stays_open_when_the_mcp_server_is_switched_off_for_the_account(): void
    {
        $jim = User::factory()->create();
        $jim->account->features()->deactivate('mcp-server');
        Feature::flushCache();

        Sanctum::actingAs($jim);

        $this->json('GET', '/api/v1/integration-calls')->assertOk();
    }
}
