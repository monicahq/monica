<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature;

use App\Enums\IntegrationCallResultEnum;
use App\Enums\IntegrationConnectionTypeEnum;
use App\Enums\IntegrationOperationEnum;
use App\Enums\IntegrationProtocolEnum;
use App\Enums\LogSourceEnum;
use App\Enums\UserActionEnum;
use App\Models\Contact;
use App\Models\IntegrationCall;
use App\Models\Log;
use App\Models\OAuthConnection;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Server\Registrar;
use Laravel\Passport\Client;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

final class RecordApiCallTest extends TestCase
{
    use RefreshDatabase;

    private User $jim;

    private string $key;

    private Vault $vault;

    protected function setUp(): void
    {
        parent::setUp();

        $this->jim = User::factory()->create();
        $this->key = $this->jim->createToken('Beet farm sync')->plainTextToken;
        $this->vault = Vault::factory()->create(['account_id' => $this->jim->account_id, 'name' => 'Dunder Mifflin']);
    }

    #[Test]
    public function it_records_a_read_with_the_key_the_route_and_the_vault_it_reached(): void
    {
        $contact = Contact::factory()->create(['account_id' => $this->jim->account_id, 'vault_id' => $this->vault->id]);

        $response = $this->withToken($this->key)->getJson("/api/v1/vaults/{$this->vault->uuid}/contacts/{$contact->uuid}")->assertOk();

        $call = IntegrationCall::query()->sole();

        $response->assertHeader('X-Request-Id', $call->uuid);
        $this->assertSame(IntegrationProtocolEnum::Rest, $call->protocol);
        $this->assertSame(IntegrationConnectionTypeEnum::ApiKey, $call->connection_type);
        $this->assertSame((string) $this->jim->tokens()->sole()->id, $call->connection_id);
        $this->assertSame('Beet farm sync', $call->connection_name);
        $this->assertSame('api.v1.contacts.show', $call->operation_name);
        $this->assertSame(IntegrationOperationEnum::Read, $call->operation);
        $this->assertSame(IntegrationCallResultEnum::Succeeded, $call->result);
        $this->assertSame('GET', $call->http_method);
        $this->assertSame(200, $call->http_status);
        $this->assertSame($this->vault->id, $call->vault_id);
        $this->assertSame('Dunder Mifflin', $call->vault_name);
        $this->assertSame(['vault' => $this->vault->uuid, 'contact' => $contact->uuid], json_decode((string) $call->parameters, true));
        $this->assertNull($call->response);
        $this->assertNotNull($call->duration_in_milliseconds);
    }

    #[Test]
    public function it_records_a_query_request_as_a_read_with_the_paging_its_body_carries(): void
    {
        $this->withToken($this->key)->json('QUERY', '/api/v1/logs', ['page' => 2, 'per_page' => 5, 'note' => 'Bears, beets'])->assertOk();

        $call = IntegrationCall::query()->sole();

        $this->assertSame('QUERY', $call->http_method);
        $this->assertSame(IntegrationOperationEnum::Read, $call->operation);
        $this->assertSame(['page' => 2, 'per_page' => 5], json_decode((string) $call->parameters, true));
    }

    #[Test]
    public function it_ties_a_change_to_its_request_and_writes_it_in_the_journal_as_coming_from_the_api(): void
    {
        $this->withToken($this->key)
            ->putJson("/api/v1/vaults/{$this->vault->uuid}", ['name' => 'Schrute Farms'])
            ->assertOk();

        $call = IntegrationCall::query()->sole();
        $log = Log::query()->where('action', UserActionEnum::VaultUpdate)->sole();

        $this->assertSame(IntegrationOperationEnum::Update, $call->operation);
        $this->assertSame('Schrute Farms', $call->vault_name);
        $this->assertSame(LogSourceEnum::Api, $log->source);
        $this->assertSame('Beet farm sync', $log->source_detail);
        $this->assertSame($call->id, $log->integration_call_id);
    }

    #[Test]
    public function it_names_the_fields_a_validation_refused_without_their_values(): void
    {
        $this->withToken($this->key)
            ->putJson("/api/v1/vaults/{$this->vault->uuid}", ['name' => '', 'description' => ['Assistant to the regional manager']])
            ->assertUnprocessable();

        $call = IntegrationCall::query()->sole();

        $this->assertSame(IntegrationCallResultEnum::InvalidParameters, $call->result);
        $this->assertSame(422, $call->http_status);
        $this->assertSame('name, description', $call->error_message);
        $this->assertNull($call->vault_id);
    }

    #[Test]
    public function it_records_a_refusal_without_naming_what_belongs_to_another_account(): void
    {
        $michael = User::factory()->create();
        $hisVault = Vault::factory()->create(['account_id' => $michael->account_id, 'name' => 'Michael Scott Paper Company']);

        $this->withToken($this->key)->getJson("/api/v1/vaults/{$hisVault->uuid}")->assertNotFound();

        $call = IntegrationCall::query()->sole();

        $this->assertSame($this->jim->account_id, $call->account_id);
        $this->assertSame(IntegrationCallResultEnum::Refused, $call->result);
        $this->assertSame(404, $call->http_status);
        $this->assertNull($call->vault_id);
        $this->assertNull($call->vault_name);
    }

    #[Test]
    public function it_records_a_request_the_rate_limit_turns_away(): void
    {
        RateLimiter::for('api', fn (): Limit => Limit::perMinute(1));

        $this->withToken($this->key)->getJson('/api/v1/me')->assertOk();
        $this->withToken($this->key)->getJson('/api/v1/me')->assertTooManyRequests();

        $this->assertSame([200, 429], IntegrationCall::query()->orderBy('id')->pluck('http_status')->all());
        $this->assertSame(IntegrationCallResultEnum::Refused, IntegrationCall::query()->latest('id')->first()->result);
    }

    #[Test]
    public function it_records_an_error_and_keeps_the_answer_the_application_gave(): void
    {
        Route::middleware(['api', 'auth:sanctum,api', 'api.token', 'api.record'])
            ->get('api/v1/broken-copier', fn (): never => throw new RuntimeException('The copier is jammed with Dwight’s beet notes'))
            ->name('api.v1.brokenCopier');

        $this->withToken($this->key)->getJson('/api/v1/broken-copier')->assertServerError();

        $call = IntegrationCall::query()->sole();

        $this->assertSame(IntegrationCallResultEnum::Error, $call->result);
        $this->assertSame(500, $call->http_status);
        $this->assertNull($call->error_message);
    }

    #[Test]
    public function it_refuses_the_request_when_its_entry_cannot_be_written(): void
    {
        Exceptions::fake();
        IntegrationCall::creating(fn (): never => throw new RuntimeException('The database went to Sandals'));

        $this->withToken($this->key)
            ->putJson("/api/v1/vaults/{$this->vault->uuid}", ['name' => 'Schrute Farms'])
            ->assertServiceUnavailable();

        $this->assertSame('Dunder Mifflin', $this->vault->refresh()->name);
        Exceptions::assertReported(fn (RuntimeException $exception): bool => str_contains($exception->getMessage(), 'could not be recorded'));
    }

    #[Test]
    public function it_answers_even_when_the_entry_cannot_be_closed(): void
    {
        Exceptions::fake();
        IntegrationCall::updating(fn (): never => throw new RuntimeException('The database went to Sandals'));

        $this->withToken($this->key)->getJson('/api/v1/me')->assertOk();

        $this->assertSame(IntegrationCallResultEnum::Interrupted, IntegrationCall::query()->sole()->result);
        Exceptions::assertReported(fn (RuntimeException $exception): bool => str_contains($exception->getMessage(), 'could not be closed'));
    }

    #[Test]
    public function it_lists_its_own_request_as_still_running_without_recording_it_twice(): void
    {
        $this->withToken($this->key)
            ->getJson('/api/v1/integration-calls')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.attributes.operation_name', 'api.v1.integrationCalls')
            ->assertJsonPath('data.0.attributes.result', 'interrupted');

        $this->assertSame(IntegrationCallResultEnum::Succeeded, IntegrationCall::query()->sole()->result);
    }

    #[Test]
    public function it_tells_two_installations_of_one_app_apart(): void
    {
        $pixel = $this->signInThroughOAuth(user: $this->jim, deviceName: 'Pixel 9');
        $iphone = $this->signInThroughOAuth(user: $this->jim, deviceName: 'iPhone 16');

        $this->withToken($pixel['access_token'])->getJson('/api/v1/me')->assertOk();
        $this->app['auth']->forgetGuards();
        $this->withToken($iphone['access_token'])->getJson('/api/v1/me')->assertOk();

        $calls = IntegrationCall::query()->orderBy('id')->get();
        $connections = OAuthConnection::query()->orderBy('id')->pluck('id')->map(fn (int $id): string => (string) $id)->all();

        $this->assertSame($connections, $calls->pluck('connection_id')->all());
        $this->assertSame([OAuthConnection::MOBILE_CLIENT_ID, OAuthConnection::MOBILE_CLIENT_ID], $calls->pluck('client_id')->all());
        $this->assertSame([IntegrationConnectionTypeEnum::OauthClient, IntegrationConnectionTypeEnum::OauthClient], $calls->pluck('connection_type')->all());
    }

    #[Test]
    public function it_keeps_one_connection_across_a_renewal_of_its_tokens(): void
    {
        $pixel = $this->signInThroughOAuth(user: $this->jim);
        $this->withToken($pixel['access_token'])->getJson('/api/v1/me')->assertOk();
        $this->app['auth']->forgetGuards();

        $renewed = $this->postJson('/oauth/token', [
            'grant_type' => 'refresh_token',
            'client_id' => OAuthConnection::MOBILE_CLIENT_ID,
            'refresh_token' => $pixel['refresh_token'],
            'scope' => OAuthConnection::API_SCOPE,
        ])->assertOk()->json();
        $this->app['auth']->forgetGuards();
        $this->withToken($renewed['access_token'])->getJson('/api/v1/me')->assertOk();

        $connections = IntegrationCall::query()->orderBy('id')->pluck('connection_id')->all();

        $this->assertCount(2, $connections);
        $this->assertSame($connections[0], $connections[1]);
        $this->assertSame((string) OAuthConnection::query()->sole()->id, $connections[0]);
    }

    #[Test]
    public function it_records_nothing_for_a_request_no_account_can_be_held_to(): void
    {
        $this->getJson('/api/v1/me')->assertUnauthorized();
        $this->withToken('not-a-key')->getJson('/api/v1/me')->assertUnauthorized();

        $assistant = Client::factory()->asPublic()->create(['name' => 'Schrute Farms Assistant', 'redirect_uris' => ['https://claude.ai/mcp/auth_callback']]);
        $tokens = $this->signInThroughOAuth(user: $this->jim, clientId: (string) $assistant->id, redirectUri: 'https://claude.ai/mcp/auth_callback', scope: Registrar::OAUTH_SCOPE);
        $this->withToken($tokens['access_token'])->getJson('/api/v1/me')->assertForbidden();

        $this->assertSame(0, IntegrationCall::query()->count());
    }
}
