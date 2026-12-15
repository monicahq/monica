<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Middleware;

use App\Helpers\FlagState;
use Closure;
use Illuminate\Http\Request;
use Laravel\Nightwatch\Facades\Nightwatch;
use Symfony\Component\HttpFoundation\Response;

class EnsureFlagIsOn
{
    /** @param  Closure(Request): (Response)  $next */
    public function handle(Request $request, Closure $next, string $flag): Response
    {
        Nightwatch::sample(config('nightwatch.sampling.features'));

        if (! FlagState::isOn($flag, $request->user()?->account)) {
            abort(404);
        }

        return $next($request);
    }
}
