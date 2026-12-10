<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Middleware;

use App\Actions\CompleteIntegrationCall;
use App\Actions\CreateIntegrationCall;
use App\Enums\LogSourceEnum;
use App\Helpers\IntegrationConnection;
use App\Models\OAuthConnection;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Laravel\Passport\AccessToken;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Records every request an API key or a connected app makes to the REST API in the integration
 * activity, and tells the journal the changes it causes came through the API.
 *
 * It runs right after authentication, so a request the rate limit turns away is recorded too, and
 * leaves alone an OAuth token the API refuses, which `EnsureApiTokenIsAccepted` answers after it.
 * The entry is written before the request runs, as interrupted, and closed from the status the
 * request was answered with; the body of the answer is never read. When the entry cannot be
 * written the request is refused, so nothing reaches the data unrecorded. An MCP tool reaching a
 * REST controller never passes here, since it calls the controller without the route's middleware.
 */
class RecordApiCall
{
    /** @param  Closure(Request): (Response)  $next */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $connection = IntegrationConnection::of($request);
        $route = $request->route();

        if (! $user instanceof User) {
            return $next($request);
        }

        if ($connection === null) {
            return $next($request);
        }

        if (! $route instanceof Route) {
            return $next($request);
        }

        $token = $user->currentAccessToken();

        if ($token instanceof AccessToken && $token->cant(OAuthConnection::API_SCOPE)) {
            return $next($request);
        }

        if (! $request->attributes->has('log_source')) {
            $request->attributes->set('log_source', LogSourceEnum::Api);
            $request->attributes->set('log_source_detail', $connection->name);
        }

        $vault = $route->parameter('vault');

        try {
            $call = new CreateIntegrationCall(user: $user, connection: $connection, route: $route, request: $request)->execute();
        } catch (Throwable) {
            report(new RuntimeException('An API request was refused because its integration call could not be recorded.'));

            abort(503);
        }

        $request->attributes->set('integration_call', $call);
        $startedAt = hrtime(true);

        $response = $next($request);

        $failure = property_exists($response, 'exception') ? $response->exception : null;

        try {
            new CompleteIntegrationCall(
                call: $call,
                status: $response->getStatusCode(),
                failure: $failure instanceof Throwable ? $failure : null,
                vault: is_string($vault) ? $vault : null,
                durationInMilliseconds: (int) round((hrtime(true) - $startedAt) / 1_000_000),
            )->execute();
        } catch (Throwable) {
            report(new RuntimeException("Integration call {$call->id} could not be closed."));
        }

        $response->headers->set('X-Request-Id', $call->uuid);

        return $response;
    }
}
