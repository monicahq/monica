<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Exceptions\FilterTimedOut;
use App\Helpers\FilterQuery;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmartListCountController extends Controller
{
    use AddressesASmartList;

    public function show(Request $request, string $vault, string $smartList): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();

        $smartList = $this->smartList($vault, $smartList);
        $definition = $smartList->definitionFor($request->user(), $this->reachesSensitiveFields($request->user()));

        $refusal = $this->onHoldRefusal($definition);

        if ($refusal !== null) {
            return $refusal;
        }

        try {
            $count = FilterQuery::withinTimeLimit(fn (): int => new FilterQuery(definition: $definition)->contacts()->count());
        } catch (FilterTimedOut) {
            return response()->json(['message' => __('These conditions took too long to compute. Try fewer, or narrower, conditions.')], 503);
        }

        return response()->json(['count' => $count]);
    }
}
