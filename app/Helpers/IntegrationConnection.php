<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\IntegrationConnectionTypeEnum;
use App\Models\OAuthConnection;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Passport\AccessToken;
use Laravel\Passport\Passport;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * What authenticated a request from outside, read from the credential and nothing else: the API key,
 * or the OAuth connection of the access token with its client beside it. A token no connection
 * follows, as an assistant connected before connections were recorded holds, names its client alone.
 */
readonly class IntegrationConnection
{
    public function __construct(
        public IntegrationConnectionTypeEnum $type,
        public ?string $id,
        public string $name,
        public ?string $clientId = null,
        public ?string $clientName = null,
    ) {}

    public static function of(Request $request): ?self
    {
        $token = $request->user()?->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            return new self(type: IntegrationConnectionTypeEnum::ApiKey, id: (string) $token->getKey(), name: (string) $token->name);
        }

        if (! $token instanceof AccessToken) {
            return null;
        }

        $connection = OAuthConnection::query()
            ->join('oauth_clients', 'oauth_clients.id', '=', 'oauth_connections.client_id')
            ->where('oauth_connections.access_token_id', (string) $token->oauth_access_token_id)
            ->first(['oauth_connections.id', 'oauth_connections.label', 'oauth_connections.client_id', 'oauth_clients.name as client_name']);

        if ($connection !== null) {
            $clientName = (string) $connection->getAttribute('client_name');

            return new self(
                type: IntegrationConnectionTypeEnum::OauthClient,
                id: (string) $connection->id,
                name: $connection->label ?? $clientName,
                clientId: $connection->client_id,
                clientName: $clientName,
            );
        }

        $clientName = (string) Passport::client()->newQuery()->find($token->oauth_client_id)?->name;

        return new self(
            type: IntegrationConnectionTypeEnum::OauthClient,
            id: null,
            name: $clientName,
            clientId: (string) $token->oauth_client_id,
            clientName: $clientName,
        );
    }

    /**
     * The identifiers of the connections of a user that are still active, the way the history names them.
     *
     * @return array{api_key: list<string>, oauth_connection: list<string>, oauth_client: list<string>}
     */
    public static function activeFor(User $user): array
    {
        $connections = OAuthConnection::query()->active()->where('user_id', $user->id)->get(['id', 'client_id']);

        return [
            'api_key' => $user->tokens()->pluck('id')->map(fn (int|string $id): string => (string) $id)->values()->all(),
            'oauth_connection' => $connections->map(fn (OAuthConnection $connection): string => (string) $connection->id)->values()->all(),
            'oauth_client' => $connections->map(fn (OAuthConnection $connection): string => $connection->client_id)->unique()->values()->all(),
        ];
    }
}
