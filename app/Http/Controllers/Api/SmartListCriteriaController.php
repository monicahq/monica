<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Helpers\FilterCatalogue;
use App\Helpers\FilterScope;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmartListCriteriaController extends Controller
{
    use AddressesASmartList;

    public function index(Request $request, string $vault): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
        $validated = $request->validate([
            'template_ids' => ['nullable', 'array', 'min:1'],
            'template_ids.*' => ['string', 'uuid'],
        ]);

        return response()->json(new FilterCatalogue(scope: new FilterScope(
            user: $request->user(),
            vault: $vault,
            templateUuids: $validated['template_ids'] ?? null,
            reachesSensitiveFields: $this->reachesSensitiveFields($request->user()),
        ))->toArray());
    }
}
