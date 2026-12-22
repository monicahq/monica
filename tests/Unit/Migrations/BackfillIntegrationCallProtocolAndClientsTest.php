<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Migrations;

use App\Enums\IntegrationConnectionTypeEnum;
use App\Models\IntegrationCall;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class BackfillIntegrationCallProtocolAndClientsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_moves_the_client_an_assistant_was_known_by_out_of_the_connection_and_keeps_the_keys(): void
    {
        $jim = User::factory()->create();
        $assistant = IntegrationCall::factory()->create([
            'account_id' => $jim->account_id,
            'user_id' => $jim->id,
            'connection_type' => IntegrationConnectionTypeEnum::OauthClient,
            'connection_id' => '0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10',
            'connection_name' => 'Claude',
            'client_id' => null,
            'client_name' => null,
        ]);
        $key = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'connection_id' => '14']);

        $this->migration()->up();

        $this->assertDatabaseHas('integration_calls', [
            'id' => $assistant->id,
            'protocol' => 'mcp',
            'connection_id' => null,
            'connection_name' => 'Claude',
            'client_id' => '0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10',
            'client_name' => 'Claude',
        ]);
        $this->assertDatabaseHas('integration_calls', ['id' => $key->id, 'protocol' => 'mcp', 'connection_id' => '14', 'client_id' => null]);
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2026_12_10_000002_backfill_integration_call_protocol_and_clients.php');
    }
}
