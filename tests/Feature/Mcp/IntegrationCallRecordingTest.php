<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Mcp;

use App\Enums\IntegrationCallResultEnum;
use App\Enums\IntegrationConnectionTypeEnum;
use App\Enums\IntegrationOperationEnum;
use App\Enums\IntegrationProtocolEnum;
use App\Enums\LogSourceEnum;
use App\Enums\MeasurementEnum;
use App\Helpers\Measurement;
use App\Http\Middleware\SetMcpLogSource;
use App\Mcp\Tools\ListVaults;
use App\Models\Contact;
use App\Models\Field;
use App\Models\IntegrationCall;
use App\Models\LifeEvent;
use App\Models\Log;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Laravel\Mcp\Facades\Mcp;
use Laravel\Mcp\Server\Tool;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Mcp\Servers\ServerWithFixtureTools;
use Tests\TestCase;

final class IntegrationCallRecordingTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private string $token;

    private Vault $vault;

    private Contact $contact;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('Dundie awards bot')->plainTextToken;
        $this->vault = Vault::factory()->create(['account_id' => $this->user->account_id, 'name' => 'Dunder Mifflin']);
        $this->contact = Contact::factory()->create([
            'vault_id' => $this->vault->id,
            'account_id' => $this->user->account_id,
            'first_name' => 'Dwight',
            'last_name' => 'Schrute',
        ]);
    }

    #[Test]
    public function it_only_resolves_the_requested_tool(): void
    {
        $resolved = [];
        $this->app->resolving(Tool::class, function (Tool $tool) use (&$resolved): void {
            $resolved[] = $tool::class;
        });

        $this->callTool('list-vaults', [])->assertOk()->assertJsonPath('result.isError', false);

        $this->assertSame([ListVaults::class], $resolved);
    }

    #[Test]
    public function a_tool_hidden_from_the_key_still_looks_unknown_when_called_directly(): void
    {
        $this->callTool('list-agent-feedback', [])->assertBadRequest()->assertJsonPath('error.code', -32602);

        $this->assertNull(IntegrationCall::query()->sole()->operation);
    }

    #[Test]
    public function it_records_a_read_with_the_vault_and_the_contact_it_reached(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-10-30 12:52:06.123', 'UTC'));

        $this->callTool('get-contact', ['vault' => $this->vault->uuid, 'contact' => $this->contact->uuid])
            ->assertOk()
            ->assertJsonPath('result.isError', false);

        $call = IntegrationCall::query()->sole();

        $this->assertSame($this->user->account_id, $call->account_id);
        $this->assertSame($this->user->id, $call->user_id);
        $this->assertSame(IntegrationConnectionTypeEnum::ApiKey, $call->connection_type);
        $this->assertSame('Dundie awards bot', $call->connection_name);
        $this->assertSame(IntegrationProtocolEnum::Mcp, $call->protocol);
        $this->assertSame((string) $this->user->tokens()->sole()->id, $call->connection_id);
        $this->assertSame('get-contact', $call->operation_name);
        $this->assertSame(IntegrationOperationEnum::Read, $call->operation);
        $this->assertSame(IntegrationCallResultEnum::Succeeded, $call->result);
        $this->assertSame($this->vault->id, $call->vault_id);
        $this->assertSame('Dunder Mifflin', $call->vault_name);
        $this->assertSame($this->contact->getMorphClass(), $call->subject_type);
        $this->assertSame($this->contact->id, $call->subject_id);
        $this->assertSame('Dwight Schrute', $call->subject_label);
        $this->assertSame('7', $call->external_request_id);
        $this->assertSame('127.0.0.1', $call->ip_address);
        $this->assertNotNull($call->duration_in_milliseconds);
        $this->assertStringEndsWith('.123', (string) $call->getRawOriginal('started_at'));
        $this->assertSame(['vault' => $this->vault->uuid, 'contact' => $this->contact->uuid], json_decode((string) $call->parameters, true));
        $this->assertNull($call->response);
        $this->assertNull($call->error_code);
    }

    #[Test]
    public function it_records_a_change_as_an_update(): void
    {
        $this->callTool('update-contact-name', [
            'vault' => $this->vault->uuid,
            'contact' => $this->contact->uuid,
            'first_name' => 'Mose',
        ])->assertOk();

        $call = IntegrationCall::query()->sole();

        $this->assertSame(IntegrationOperationEnum::Update, $call->operation);
        $this->assertSame(IntegrationCallResultEnum::Succeeded, $call->result);
        $this->assertSame($this->contact->id, $call->subject_id);
        $this->assertSame([['measurement' => MeasurementEnum::McpToolCalled, 'attributes' => ['tool' => 'update-contact-name', 'outcome' => 'succeeded']]], Measurement::counted(MeasurementEnum::McpToolCalled));
    }

    #[Test]
    public function it_records_a_tool_reaching_the_api_once_and_ties_its_changes_to_it(): void
    {
        $this->callTool('update-contact-name', [
            'vault' => $this->vault->uuid,
            'contact' => $this->contact->uuid,
            'first_name' => 'Mose',
        ])->assertOk()->assertJsonPath('result.isError', false);

        $call = IntegrationCall::query()->sole();
        $log = Log::query()->where('loggable_id', $this->contact->id)->sole();

        $this->assertSame(IntegrationProtocolEnum::Mcp, $call->protocol);
        $this->assertSame(LogSourceEnum::Mcp, $log->source);
        $this->assertSame('Dundie awards bot', $log->source_detail);
        $this->assertSame($call->id, $log->integration_call_id);
    }

    #[Test]
    public function it_records_a_refusal_without_naming_what_belongs_to_another_account(): void
    {
        $michael = User::factory()->create();
        $hisVault = Vault::factory()->create(['account_id' => $michael->account_id]);
        $hisContact = Contact::factory()->create(['vault_id' => $hisVault->id, 'account_id' => $michael->account_id]);

        $this->callTool('get-contact', ['vault' => $hisVault->uuid, 'contact' => $hisContact->uuid])
            ->assertOk()
            ->assertJsonPath('result.isError', true);

        $call = IntegrationCall::query()->sole();

        $this->assertSame($this->user->account_id, $call->account_id);
        $this->assertSame(IntegrationCallResultEnum::Refused, $call->result);
        $this->assertSame(-32602, $call->error_code);
        $this->assertNull($call->vault_id);
        $this->assertNull($call->vault_name);
        $this->assertNull($call->subject_id);
        $this->assertNull($call->subject_label);
        $this->assertSame([['measurement' => MeasurementEnum::McpToolCalled, 'attributes' => ['tool' => 'get-contact', 'outcome' => 'refused']]], Measurement::counted(MeasurementEnum::McpToolCalled));
    }

    #[Test]
    public function it_records_parameters_the_tool_rejects(): void
    {
        $this->callTool('update-life-event', [
            'vault' => $this->vault->uuid,
            'life_event' => LifeEvent::factory()->create(['account_id' => $this->vault->account_id, 'vault_id' => $this->vault->id])->uuid,
            'happened_on' => '31/02/1978',
        ])->assertOk()->assertJsonPath('result.isError', true);

        $call = IntegrationCall::query()->sole();

        $this->assertSame(IntegrationCallResultEnum::InvalidParameters, $call->result);
        $this->assertSame(-32602, $call->error_code);
        $this->assertSame('happened_on', $call->error_message);
    }

    #[Test]
    public function it_records_a_tool_that_does_not_exist_as_invalid_parameters(): void
    {
        $this->callTool('fire-toby', [])->assertBadRequest()->assertJsonPath('error.code', -32602);

        $call = IntegrationCall::query()->sole();

        $this->assertSame('fire-toby', $call->operation_name);
        $this->assertNull($call->error_message);
        $this->assertNull($call->operation);
        $this->assertSame(IntegrationCallResultEnum::InvalidParameters, $call->result);
        $this->assertSame(-32602, $call->error_code);
        $this->assertSame([['measurement' => MeasurementEnum::McpToolCalled, 'attributes' => ['tool' => 'unknown', 'outcome' => 'invalid_parameters']]], Measurement::counted(MeasurementEnum::McpToolCalled));
    }

    #[Test]
    public function it_records_an_error_the_server_answered_with_a_status_of_200(): void
    {
        $this->registerFixtureServer();

        $this->callTool('break-unexpectedly', [], '/mcp-fixture')
            ->assertOk()
            ->assertJsonPath('result.isError', true);

        $call = IntegrationCall::query()->sole();

        $this->assertSame(IntegrationCallResultEnum::Error, $call->result);
        $this->assertSame(-32603, $call->error_code);
    }

    #[Test]
    public function it_holds_a_running_call_as_interrupted_until_it_returns(): void
    {
        $this->registerFixtureServer();

        $response = $this->callTool('read-own-call-history', [], '/mcp-fixture')->assertOk();

        $this->assertSame(
            ['rows' => 1, 'result' => 'interrupted', 'duration_in_milliseconds' => null],
            json_decode($response->json('result.content.0.text'), true),
        );
        $this->assertSame(IntegrationCallResultEnum::Succeeded, IntegrationCall::query()->sole()->result);
    }

    #[Test]
    public function it_keeps_only_the_identifiers_among_the_arguments(): void
    {
        $sensitive = Field::factory()->create(['account_id' => $this->user->account_id, 'is_sensitive' => true]);

        $this->callTool('update-life-event', [
            'vault' => $this->vault->uuid,
            'life_event' => 'dundies-2005',
            'password' => 'bears-beets-battlestar',
            'narrative' => str_repeat('That’s what she said. ', 2000),
            'fields' => [$sensitive->id => 'Allergic to nothing but Toby'],
        ])->assertOk();

        $call = IntegrationCall::query()->sole();

        $this->assertSame(['vault' => $this->vault->uuid], json_decode((string) $call->parameters, true));
        $this->assertFalse($call->parameters_truncated);
        $this->assertNull($call->response);
    }

    #[Test]
    public function it_keeps_the_ids_of_a_call_about_a_task_and_never_its_title(): void
    {
        $tasks = Task::factory()->count(2)->create(['vault_id' => $this->vault->id, 'title' => 'Hide the stapler in jelly']);
        $arguments = ['vault' => $this->vault->uuid, 'task' => $tasks[0]->uuid, 'type' => 'blocks', 'related_task' => $tasks[1]->uuid];

        $this->callTool('create-task-relationship', $arguments)->assertOk()->assertJsonPath('result.isError', false);

        $call = IntegrationCall::query()->sole();

        $this->assertSame($tasks[0]->id, $call->subject_id);
        $this->assertNull($call->subject_label);
        $this->assertSame($arguments['task'], json_decode((string) $call->parameters, true)['task']);
        $this->assertSame($arguments['related_task'], json_decode((string) $call->parameters, true)['related_task']);
        $this->assertStringNotContainsString('stapler', $call->toJson());
    }

    #[Test]
    public function it_records_nothing_for_a_request_without_a_valid_key(): void
    {
        $this->postJson('/mcp', $this->envelope('get-contact', []))->assertUnauthorized();

        $this->actingAs($this->user)->postJson('/mcp', $this->envelope('get-contact', []))->assertUnauthorized();

        $this->withToken('not-a-key')->postJson('/mcp', $this->envelope('get-contact', []))->assertUnauthorized();

        $this->assertSame(0, IntegrationCall::query()->count());
    }

    /** @param  array<string, mixed>  $arguments */
    private function callTool(string $tool, array $arguments, string $uri = '/mcp'): TestResponse
    {
        return $this->withToken($this->token)->postJson($uri, $this->envelope($tool, $arguments));
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    private function envelope(string $tool, array $arguments): array
    {
        return [
            'jsonrpc' => '2.0',
            'id' => 7,
            'method' => 'tools/call',
            'params' => ['name' => $tool, 'arguments' => $arguments],
        ];
    }

    private function registerFixtureServer(): void
    {
        Mcp::web('mcp-fixture', ServerWithFixtureTools::class)
            ->middleware(['api', 'auth:sanctum,api', SetMcpLogSource::class]);
    }
}
