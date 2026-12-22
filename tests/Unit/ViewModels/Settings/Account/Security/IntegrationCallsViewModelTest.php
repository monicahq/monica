<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Settings\Account\Security;

use App\Enums\IntegrationOperationEnum;
use App\Models\IntegrationCall;
use App\Models\Log;
use App\Models\OAuthConnection;
use App\Models\User;
use App\ViewModels\Settings\Account\Security\IntegrationCallsViewModel;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Client;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class IntegrationCallsViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_groups_the_calls_by_day_in_the_time_zone_of_the_user_newest_first(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-10-23 15:00:00', 'UTC'));
        $jim = User::factory()->create(['timezone' => 'America/New_York']);

        IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'subject_label' => 'Pam Beesly', 'started_at' => '2026-10-23 14:00:00']);
        IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'subject_label' => 'Dwight Schrute', 'started_at' => '2026-10-23 02:00:00']);
        IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'subject_label' => 'Angela Martin', 'started_at' => '2026-10-23 03:30:00']);
        IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'subject_label' => 'Kevin Malone', 'started_at' => '2026-10-19 12:00:00']);

        $days = new IntegrationCallsViewModel(user: $jim)->days();

        $this->assertStringContainsString('Pam Beesly', $days[0]['rows'][0]['description']);
        $this->assertStringContainsString('Angela Martin', $days[1]['rows'][0]['description']);
        $this->assertStringContainsString('Dwight Schrute', $days[1]['rows'][1]['description']);
        $this->assertStringContainsString('2026', $days[2]['label']);
        $this->assertSame('22:00', $days[1]['rows'][1]['time']);
    }

    #[Test]
    public function it_leaves_out_the_calls_of_another_account(): void
    {
        $jim = User::factory()->create();
        $michael = User::factory()->create();

        IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id]);
        IntegrationCall::factory()->create(['account_id' => $michael->account_id, 'user_id' => $michael->id]);

        $viewModel = new IntegrationCallsViewModel(user: $jim);

        $this->assertSame(1, $viewModel->entries()->total());
        $this->assertSame($jim->account_id, $viewModel->entries()->items()[0]->account_id);
    }

    #[Test]
    public function it_keeps_the_name_of_a_key_that_was_revoked(): void
    {
        $jim = User::factory()->create();
        $key = $jim->createToken('Prank calendar bot');

        IntegrationCall::factory()->create([
            'account_id' => $jim->account_id,
            'user_id' => $jim->id,
            'connection_id' => (string) $key->accessToken->getKey(),
            'connection_name' => 'Prank calendar bot',
        ]);

        $key->accessToken->delete();

        $this->assertSame('Prank calendar bot', new IntegrationCallsViewModel(user: $jim)->days()[0]['rows'][0]['connection']);
    }

    #[Test]
    public function it_describes_a_call_by_its_operation_its_outcome_and_what_it_reached(): void
    {
        $viewModel = new IntegrationCallsViewModel(user: User::factory()->create());

        $this->assertStringContainsString('Dwight Schrute', $viewModel->description(IntegrationCall::factory()->make()));
        $this->assertStringContainsString('Toby Flenderson', $viewModel->description(IntegrationCall::factory()->make(['operation' => IntegrationOperationEnum::Delete, 'subject_label' => 'Toby Flenderson'])));
    }

    #[Test]
    public function it_spells_out_what_a_row_unfolds_into(): void
    {
        $jim = User::factory()->create(['timezone' => 'Europe/Paris']);

        IntegrationCall::factory()->invalidParameters()->overRest()->create([
            'account_id' => $jim->account_id,
            'user_id' => $jim->id,
            'http_method' => 'PUT',
            'http_status' => 422,
            'parameters' => '{"vault":"0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10"}',
            'started_at' => '2026-10-23 12:32:07.412',
        ]);

        $row = new IntegrationCallsViewModel(user: $jim)->days()[0]['rows'][0];

        $this->assertSame('REST API', $row['protocol']);
        $this->assertSame('api.v1.contacts.show', $row['operationName']);
        $this->assertSame('PUT 422', $row['http']);
        $this->assertSame('These fields were refused: happened_on', $row['reason']);
        $this->assertSame("{\n    \"vault\": \"0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10\"\n}", $row['parameters']);
        $this->assertArrayNotHasKey('response', $row);
        $this->assertSame('58 ms', $row['duration']);
        $this->assertStringContainsString('14:32:07.412', $row['when']);
        $this->assertStringContainsString('Europe/Paris', $row['when']);
    }

    #[Test]
    public function it_names_the_app_behind_a_connection_and_says_when_it_is_no_longer_connected(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-10-23 15:00:00', 'UTC'));
        $jim = User::factory()->create();
        $key = $jim->createToken('Beet farm sync');

        IntegrationCall::factory()->overRest()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'connection_id' => (string) $key->accessToken->getKey()]);
        IntegrationCall::factory()->overOAuth()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'connection_name' => 'Pixel 9', 'client_name' => 'Monica for Android', 'started_at' => now()->subMinute()]);

        $rows = new IntegrationCallsViewModel(user: $jim)->days()[0]['rows'];

        $this->assertTrue($rows[0]['isConnected']);
        $this->assertSame('Pixel 9', $rows[1]['connection']);
        $this->assertSame('Monica for Android', $rows[1]['client']);
        $this->assertFalse($rows[1]['isConnected']);
    }

    #[Test]
    public function it_lists_the_journal_entries_a_request_caused(): void
    {
        $jim = User::factory()->create();
        $call = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id]);
        Log::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'integration_call_id' => $call->id]);

        $row = new IntegrationCallsViewModel(user: $jim)->days()[0]['rows'][0];

        $this->assertCount(1, $row['changes']);
    }

    #[Test]
    public function it_says_whether_the_list_is_narrowed_and_whether_the_account_has_any_request(): void
    {
        $jim = User::factory()->create();

        $this->assertFalse(new IntegrationCallsViewModel(user: $jim)->hasAnyCall());

        IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id]);

        $this->assertTrue(new IntegrationCallsViewModel(user: $jim, filters: ['protocol' => 'rest'])->isFiltered());
        $this->assertFalse(new IntegrationCallsViewModel(user: $jim, filters: ['protocol' => null])->isFiltered());
        $this->assertTrue(new IntegrationCallsViewModel(user: $jim)->hasAnyCall());
    }

    #[Test]
    public function it_offers_the_connections_and_operations_the_account_has_actually_used(): void
    {
        $jim = User::factory()->create();
        $michael = User::factory()->create();

        IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'connection_id' => '14', 'connection_name' => 'Dundie awards bot', 'operation_name' => 'list-vaults']);
        IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'connection_id' => '14', 'connection_name' => 'Dundie awards bot']);
        IntegrationCall::factory()->overOAuth()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'connection_id' => null, 'client_id' => 'c1', 'operation_name' => 'list-vaults']);
        IntegrationCall::factory()->create(['account_id' => $michael->account_id, 'user_id' => $michael->id, 'connection_name' => 'Prison Mike', 'operation_name' => 'delete-contact-reminder']);

        $viewModel = new IntegrationCallsViewModel(user: $jim);

        $this->assertSame(['oauth_client:c1' => 'Claude (no longer connected)', 'api_key:14' => 'Dundie awards bot (no longer connected)'], $viewModel->connectionChoices());
        $this->assertSame(['get-contact', 'list-vaults'], $viewModel->operationNameChoices());
        $this->assertSame(['day', 'week', 'month', 'all'], array_keys($viewModel->periodChoices()));
        $this->assertSame(['rest', 'mcp'], array_keys($viewModel->protocolChoices()));
        $this->assertCount(5, $viewModel->resultChoices());
    }

    #[Test]
    public function it_offers_no_mcp_filter_while_the_mcp_server_is_switched_off(): void
    {
        $jim = User::factory()->create();
        IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'operation_name' => 'list-vaults']);
        IntegrationCall::factory()->overRest()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'operation_name' => 'api.v1.vaults']);
        $jim->account->features()->deactivate('mcp-server');
        Feature::flushCache();

        $viewModel = new IntegrationCallsViewModel(user: $jim);

        $this->assertSame(['rest'], array_keys($viewModel->protocolChoices()));
        $this->assertSame(['api.v1.vaults'], $viewModel->operationNameChoices());
    }

    #[Test]
    public function it_offers_the_connection_it_was_opened_on_even_before_that_connection_made_a_request(): void
    {
        $jim = User::factory()->create();
        $key = $jim->createToken('Beet farm sync');
        $filter = "api_key:{$key->accessToken->getKey()}";

        $viewModel = new IntegrationCallsViewModel(user: $jim, filters: ['connection' => $filter]);

        $this->assertSame([$filter => 'Beet farm sync'], $viewModel->connectionChoices());
    }

    #[Test]
    public function it_names_the_client_it_was_opened_on_only_when_the_user_signed_in_through_it(): void
    {
        $jim = User::factory()->create();
        $dwight = User::factory()->create();
        $assistant = Client::factory()->asPublic()->create(['name' => 'Schrute Farms Assistant', 'redirect_uris' => ['https://claude.ai/mcp/auth_callback']]);
        OAuthConnection::factory()->create(['user_id' => $dwight->id, 'client_id' => $assistant->id]);
        $filter = "oauth_client:{$assistant->id}";

        $this->assertSame([$filter => $filter], new IntegrationCallsViewModel(user: $jim, filters: ['connection' => $filter])->connectionChoices());
        $this->assertSame([$filter => 'Schrute Farms Assistant'], new IntegrationCallsViewModel(user: $dwight, filters: ['connection' => $filter])->connectionChoices());
    }
}
