<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Middleware;

use App\Enums\LogSourceEnum;
use App\Helpers\IntegrationConnection;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetMcpLogSource
{
    /** @param  Closure(Request): (Response)  $next */
    public function handle(Request $request, Closure $next): Response
    {
        $connection = IntegrationConnection::of($request);

        $request->attributes->set('log_source', LogSourceEnum::Mcp);
        $request->attributes->set('log_source_detail', $connection?->name);
        $request->attributes->set('integration_connection', $connection);

        return $next($request);
    }
}
