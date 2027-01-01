<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Models\IntegrationCall;
use App\Models\Log;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class IntegrationCallTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_prunes_the_calls_older_than_the_retention(): void
    {
        $jim = User::factory()->create();

        $old = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'started_at' => now()->subDays(91)]);
        $recent = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'started_at' => now()->subDays(89)]);

        $this->artisan('model:prune', ['--model' => [IntegrationCall::class]])->assertSuccessful();

        $this->assertModelMissing($old);
        $this->assertModelExists($recent);
    }

    #[Test]
    public function it_keeps_at_least_a_day_when_the_retention_is_set_to_nothing(): void
    {
        config(['monica.integration_call_retention_in_days' => 0]);
        $jim = User::factory()->create();

        $yesterday = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'started_at' => now()->subDays(2)]);
        $anHourAgo = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'started_at' => now()->subHour()]);

        $this->artisan('model:prune', ['--model' => [IntegrationCall::class]])->assertSuccessful();

        $this->assertModelMissing($yesterday);
        $this->assertModelExists($anHourAgo);
    }

    #[Test]
    public function it_narrows_the_calls_to_a_period_counted_back_from_now(): void
    {
        $jim = User::factory()->create();

        $today = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'started_at' => now()->subHours(2)]);
        $lastWeek = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'started_at' => now()->subDays(5)]);
        $lastMonth = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'started_at' => now()->subDays(20)]);
        $older = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'started_at' => now()->subDays(60)]);

        $this->assertSame([$today->id], IntegrationCall::query()->matching(['period' => 'day'])->pluck('id')->all());
        $this->assertEqualsCanonicalizing([$today->id, $lastWeek->id], IntegrationCall::query()->matching(['period' => 'week'])->pluck('id')->all());
        $this->assertEqualsCanonicalizing([$today->id, $lastWeek->id, $lastMonth->id], IntegrationCall::query()->matching(['period' => 'month'])->pluck('id')->all());
        $this->assertEqualsCanonicalizing([$today->id, $lastWeek->id, $lastMonth->id, $older->id], IntegrationCall::query()->matching(['period' => 'all'])->pluck('id')->all());
    }

    #[Test]
    public function it_narrows_the_calls_to_a_protocol_an_operation_and_an_oauth_connection_or_client(): void
    {
        $jim = User::factory()->create();

        $assistant = IntegrationCall::factory()->overOAuth()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'connection_id' => '3', 'client_id' => 'claude']);
        $before = IntegrationCall::factory()->overOAuth()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'connection_id' => null, 'client_id' => 'claude']);
        $phone = IntegrationCall::factory()->overOAuth()->overRest()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'connection_id' => '4', 'client_id' => 'mobile', 'operation' => 'delete']);

        $this->assertSame([$assistant->id], IntegrationCall::query()->matching(['connection' => 'oauth_connection:3'])->pluck('id')->all());
        $this->assertEqualsCanonicalizing([$assistant->id, $before->id], IntegrationCall::query()->matching(['connection' => 'oauth_client:claude'])->pluck('id')->all());
        $this->assertSame([$phone->id], IntegrationCall::query()->matching(['protocol' => 'rest'])->pluck('id')->all());
        $this->assertSame([$phone->id], IntegrationCall::query()->matching(['operation' => 'delete'])->pluck('id')->all());
        $this->assertSame([], IntegrationCall::query()->matching(['connection' => 'webhook:3'])->pluck('id')->all());
    }

    #[Test]
    public function it_narrows_the_calls_to_one_connection_one_result_and_one_tool(): void
    {
        $jim = User::factory()->create();

        $key = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'connection_id' => '14']);
        $otherKey = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'connection_id' => '15']);
        $refused = IntegrationCall::factory()->refused()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'connection_id' => '14', 'operation_name' => 'delete-life-event']);

        $this->assertEqualsCanonicalizing([$key->id, $refused->id], IntegrationCall::query()->matching(['connection' => 'api_key:14'])->pluck('id')->all());
        $this->assertSame([], IntegrationCall::query()->matching(['connection' => 'oauth_client:14'])->pluck('id')->all());
        $this->assertSame([$refused->id], IntegrationCall::query()->matching(['result' => 'refused'])->pluck('id')->all());
        $this->assertSame([$refused->id], IntegrationCall::query()->matching(['operation_name' => 'delete-life-event'])->pluck('id')->all());
        $this->assertSame([$refused->id], IntegrationCall::query()->matching(['period' => 'day', 'connection' => 'api_key:14', 'result' => 'refused', 'operation_name' => 'delete-life-event'])->pluck('id')->all());
        $this->assertSame([$otherKey->id], IntegrationCall::query()->matching(['connection' => 'api_key:15', 'result' => 'succeeded', 'operation_name' => 'get-contact'])->pluck('id')->all());
    }

    #[Test]
    public function it_narrows_the_calls_to_one_request_by_its_uuid(): void
    {
        $jim = User::factory()->create();
        $call = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id]);
        IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id]);

        $this->assertSame([$call->id], IntegrationCall::query()->matching(['request' => $call->uuid])->pluck('id')->all());
    }

    #[Test]
    public function it_keeps_the_log_entries_of_a_request_it_prunes(): void
    {
        $jim = User::factory()->create();
        $old = IntegrationCall::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'started_at' => now()->subDays(91)]);
        $log = Log::factory()->create(['account_id' => $jim->account_id, 'user_id' => $jim->id, 'integration_call_id' => $old->id]);

        $this->artisan('model:prune', ['--model' => [IntegrationCall::class]])->assertSuccessful();

        $this->assertModelMissing($old);
        $this->assertDatabaseHas('logs', ['id' => $log->id, 'integration_call_id' => null]);
    }
}
