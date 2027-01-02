<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CompleteIntegrationCall;
use App\Enums\IntegrationCallResultEnum;
use App\Models\IntegrationCall;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CompleteIntegrationCallTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{int, IntegrationCallResultEnum}> */
    public static function statuses(): array
    {
        return [
            'an answer' => [200, IntegrationCallResultEnum::Succeeded],
            'a creation' => [201, IntegrationCallResultEnum::Succeeded],
            'a redirection' => [302, IntegrationCallResultEnum::Succeeded],
            'a bad request' => [400, IntegrationCallResultEnum::InvalidParameters],
            'an unknown key' => [401, IntegrationCallResultEnum::Refused],
            'a forbidden scope' => [403, IntegrationCallResultEnum::Refused],
            'another account' => [404, IntegrationCallResultEnum::Refused],
            'a conflict' => [409, IntegrationCallResultEnum::Refused],
            'a validation' => [422, IntegrationCallResultEnum::InvalidParameters],
            'the rate limit' => [429, IntegrationCallResultEnum::Refused],
            'a crash' => [500, IntegrationCallResultEnum::Error],
            'an unavailable service' => [503, IntegrationCallResultEnum::Error],
        ];
    }

    #[Test]
    #[DataProvider('statuses')]
    public function it_reads_the_result_from_the_status(int $status, IntegrationCallResultEnum $result): void
    {
        $this->assertSame($result, CompleteIntegrationCall::result($status));
    }

    #[Test]
    public function it_names_the_vault_a_request_reached_only_when_it_succeeded_inside_the_account(): void
    {
        $jim = User::factory()->create();
        $michael = User::factory()->create();
        $ours = Vault::factory()->create(['account_id' => $jim->account_id, 'name' => 'Dunder Mifflin']);
        $his = Vault::factory()->create(['account_id' => $michael->account_id, 'name' => 'Michael Scott Paper Company']);

        $reached = $this->completed($jim, 200, $ours->uuid);
        $refused = $this->completed($jim, 404, $ours->uuid);
        $elsewhere = $this->completed($jim, 200, $his->uuid);

        $this->assertDatabaseHas('integration_calls', ['id' => $reached->id, 'vault_id' => $ours->id, 'vault_name' => 'Dunder Mifflin', 'http_status' => 200, 'duration_in_milliseconds' => 34]);
        $this->assertDatabaseHas('integration_calls', ['id' => $refused->id, 'vault_id' => null, 'vault_name' => null]);
        $this->assertDatabaseHas('integration_calls', ['id' => $elsewhere->id, 'vault_id' => null, 'vault_name' => null]);
    }

    #[Test]
    public function it_names_the_vault_a_request_reached_through_its_readable_address(): void
    {
        $jim = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $jim->account_id, 'name' => 'Dunder Mifflin']);

        $reached = $this->completed($jim, 200, $vault->slug);

        $this->assertDatabaseHas('integration_calls', ['id' => $reached->id, 'vault_id' => $vault->id, 'vault_name' => 'Dunder Mifflin']);
    }

    private function completed(User $user, int $status, string $vault): IntegrationCall
    {
        $call = IntegrationCall::factory()->overRest()->interrupted()->create([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'vault_id' => null,
            'vault_name' => null,
        ]);

        return new CompleteIntegrationCall(call: $call, status: $status, failure: null, vault: $vault, durationInMilliseconds: 34)->execute();
    }
}
