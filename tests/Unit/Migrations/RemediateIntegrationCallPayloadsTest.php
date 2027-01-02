<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Migrations;

use App\Models\IntegrationCall;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RemediateIntegrationCallPayloadsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_keeps_only_the_identifiers_of_the_arguments_and_erases_answers_and_error_messages(): void
    {
        $jim = User::factory()->create();
        $call = IntegrationCall::factory()->create([
            'account_id' => $jim->account_id,
            'user_id' => $jim->id,
            'parameters' => '{"vault":"0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10","contact":"Dwight Schrute","notes":"Allergic to nothing but Toby","password":"[masked]"}',
            'parameters_truncated' => false,
            'response' => '{"first_name":"Dwight","last_name":"Schrute"}',
            'response_truncated' => true,
            'error_message' => 'The date 31/02/1978 is not valid.',
        ]);

        $this->migration()->up();

        $this->assertDatabaseHas('integration_calls', [
            'id' => $call->id,
            'parameters' => '{"vault":"0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10"}',
            'response' => null,
            'response_truncated' => false,
            'error_message' => null,
        ]);
    }

    #[Test]
    public function it_drops_arguments_that_were_cut_or_hold_no_identifier(): void
    {
        $jim = User::factory()->create();
        $cut = IntegrationCall::factory()->create([
            'account_id' => $jim->account_id,
            'user_id' => $jim->id,
            'parameters' => '{"vault":"0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10","narrative":"That’s what she',
            'parameters_truncated' => true,
        ]);
        $nameOnly = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'parameters' => '{"first_name":"Mose"}']);

        $this->migration()->up();

        $this->assertDatabaseHas('integration_calls', ['id' => $cut->id, 'parameters' => null, 'parameters_truncated' => false]);
        $this->assertDatabaseHas('integration_calls', ['id' => $nameOnly->id, 'parameters' => null]);
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2026_12_10_000003_remediate_integration_call_payloads.php');
    }
}
