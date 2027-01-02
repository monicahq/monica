<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\IntegrationConnectionTypeEnum;
use App\Helpers\IntegrationConnection;
use App\Models\OAuthConnection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Laravel\Passport\AccessToken;
use Laravel\Passport\Client;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class IntegrationConnectionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_names_an_api_key_by_its_id_and_name(): void
    {
        $jim = User::factory()->create();
        $key = $jim->createToken('Beet farm sync');
        $jim->withAccessToken($key->accessToken);

        $connection = IntegrationConnection::of($this->requestBy($jim));

        $this->assertSame(IntegrationConnectionTypeEnum::ApiKey, $connection->type);
        $this->assertSame((string) $key->accessToken->getKey(), $connection->id);
        $this->assertSame('Beet farm sync', $connection->name);
        $this->assertNull($connection->clientId);
    }

    #[Test]
    public function it_names_the_connection_a_token_belongs_to_and_its_client_beside_it(): void
    {
        $jim = User::factory()->create();
        $token = $this->oauthTokenFor(user: $jim);
        $connection = OAuthConnection::factory()->create(['user_id' => $jim->id, 'client_id' => $token->client_id, 'access_token_id' => $token->id, 'label' => 'Pixel 9']);
        $jim->withAccessToken(new AccessToken(['oauth_access_token_id' => $token->id, 'oauth_client_id' => $token->client_id, 'oauth_user_id' => $jim->id]));

        $found = IntegrationConnection::of($this->requestBy($jim));

        $this->assertSame(IntegrationConnectionTypeEnum::OauthClient, $found->type);
        $this->assertSame((string) $connection->id, $found->id);
        $this->assertSame('Pixel 9', $found->name);
        $this->assertSame($token->client_id, $found->clientId);
        $this->assertSame('Schrute Farms Assistant', $found->clientName);
    }

    #[Test]
    public function it_names_only_the_client_of_a_token_no_connection_follows(): void
    {
        $jim = User::factory()->create();
        $client = Client::factory()->asPublic()->create(['name' => 'Claude']);
        $jim->withAccessToken(new AccessToken(['oauth_access_token_id' => 'unknown-token', 'oauth_client_id' => $client->id, 'oauth_user_id' => $jim->id]));

        $found = IntegrationConnection::of($this->requestBy($jim));

        $this->assertNull($found->id);
        $this->assertSame('Claude', $found->name);
        $this->assertSame((string) $client->id, $found->clientId);
    }

    #[Test]
    public function it_names_nothing_when_nobody_presented_a_credential(): void
    {
        $this->assertNull(IntegrationConnection::of(Request::create('/api/v1/me', server: ['HTTP_USER_AGENT' => 'Monica for Android'])));
    }

    private function requestBy(User $user): Request
    {
        $request = Request::create('/api/v1/me');
        $request->setUserResolver(fn (): User => $user);

        return $request;
    }
}
