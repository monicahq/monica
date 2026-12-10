<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Enums\IntegrationCallResultEnum;
use App\Enums\IntegrationConnectionTypeEnum;
use App\Enums\IntegrationOperationEnum;
use App\Enums\IntegrationProtocolEnum;
use App\Models\Account;
use App\Models\IntegrationCall;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Override;

/** @extends Factory<IntegrationCall> */
class IntegrationCallFactory extends Factory
{
    protected $model = IntegrationCall::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'account_id' => Account::factory(),
            'user_id' => fn (array $attributes): int => User::factory()->create(['account_id' => $attributes['account_id']])->id,
            'protocol' => IntegrationProtocolEnum::Mcp,
            'connection_type' => IntegrationConnectionTypeEnum::ApiKey,
            'connection_id' => '1',
            'connection_name' => 'Jim’s assistant',
            'client_id' => null,
            'client_name' => null,
            'operation_name' => 'get-contact',
            'operation' => IntegrationOperationEnum::Read,
            'vault_id' => null,
            'vault_name' => 'Dunder Mifflin',
            'subject_type' => null,
            'subject_id' => null,
            'subject_label' => 'Dwight Schrute',
            'result' => IntegrationCallResultEnum::Succeeded,
            'error_code' => null,
            'error_message' => null,
            'http_method' => null,
            'http_status' => null,
            'parameters' => '{"vault":"0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f10","contact":"0198f6a4-7c2e-7d3b-9a61-5e0b4c8d2f11"}',
            'parameters_truncated' => false,
            'response' => null,
            'response_truncated' => false,
            'external_request_id' => (string) Str::uuid(),
            'ip_address' => '203.0.113.7',
            'started_at' => now(),
            'duration_in_milliseconds' => 58,
        ];
    }

    public function refused(): static
    {
        return $this->state(fn (array $attributes): array => [
            'result' => IntegrationCallResultEnum::Refused,
            'error_code' => -32602,
            'error_message' => null,
            'vault_name' => null,
            'subject_label' => null,
        ]);
    }

    public function invalidParameters(): static
    {
        return $this->state(fn (array $attributes): array => [
            'operation_name' => 'update-life-event',
            'operation' => IntegrationOperationEnum::Update,
            'result' => IntegrationCallResultEnum::InvalidParameters,
            'error_code' => -32602,
            'error_message' => 'happened_on',
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'result' => IntegrationCallResultEnum::Error,
            'error_code' => -32603,
            'error_message' => null,
        ]);
    }

    public function interrupted(): static
    {
        return $this->state(fn (array $attributes): array => [
            'result' => IntegrationCallResultEnum::Interrupted,
            'duration_in_milliseconds' => null,
        ]);
    }

    public function overOAuth(): static
    {
        return $this->state(fn (array $attributes): array => [
            'connection_type' => IntegrationConnectionTypeEnum::OauthClient,
            'connection_id' => '7',
            'connection_name' => 'Claude',
            'client_id' => (string) Str::uuid(),
            'client_name' => 'Claude',
        ]);
    }

    public function overRest(): static
    {
        return $this->state(fn (array $attributes): array => [
            'protocol' => IntegrationProtocolEnum::Rest,
            'connection_name' => 'Beet farm sync',
            'operation_name' => 'api.v1.contacts.show',
            'http_method' => 'GET',
            'http_status' => 200,
            'external_request_id' => null,
        ]);
    }
}
