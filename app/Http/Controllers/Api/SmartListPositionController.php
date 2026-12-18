<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\UpdateSmartListPosition;
use App\Http\Controllers\Controller;
use App\Http\Resources\SmartListResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmartListPositionController extends Controller
{
    use AddressesASmartList;

    public function update(Request $request, string $vault, string $smartList): JsonResponse
    {
        $vault = $request->user()->vaults()->addressedBy($vault)->firstOrFail();
        $smartList = $this->smartList($vault, $smartList);
        $definition = $smartList->definitionFor($request->user(), $this->reachesSensitiveFields($request->user()));

        if ($refusal = $this->sensitiveRefusal($definition)) {
            return $refusal;
        }

        $validated = $request->validate([
            'position' => ['required', 'integer', 'min:1'],
        ]);

        $smartList = new UpdateSmartListPosition(
            user: $request->user(),
            smartList: $smartList,
            position: (int) $validated['position'],
        )->execute();

        return new SmartListResource($smartList, $definition)->response();
    }
}
