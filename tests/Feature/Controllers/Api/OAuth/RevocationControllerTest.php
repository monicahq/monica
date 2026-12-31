<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\OAuth;

use App\Models\OAuthConnection;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RevocationControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_ends_the_connection_holding_the_refresh_token(): void
    {
        Queue::fake();

        $connection = OAuthConnection::factory()->create([
            'user_id' => User::factory()->create()->id,
            'refresh_token_hash' => hash('sha256', 'jello-stapler'),
        ]);

        $this->post('/oauth/revoke', [
            'token' => 'jello-stapler',
            'token_type_hint' => 'refresh_token',
            'client_id' => OAuthConnection::MOBILE_CLIENT_ID,
        ])->assertOk()->assertContent('');

        $this->assertInstanceOf(CarbonImmutable::class, $connection->refresh()->ended_at);
    }

    #[Test]
    public function it_answers_the_same_for_a_token_nobody_holds(): void
    {
        $this->post('/oauth/revoke', ['token' => 'beets', 'client_id' => OAuthConnection::MOBILE_CLIENT_ID])
            ->assertOk()
            ->assertContent('');
    }

    #[Test]
    public function it_asks_for_the_token_in_the_shape_of_an_oauth_error(): void
    {
        $this->postJson('/oauth/revoke', ['client_id' => OAuthConnection::MOBILE_CLIENT_ID])
            ->assertStatus(400)
            ->assertJsonPath('error', 'invalid_request');
    }
}
