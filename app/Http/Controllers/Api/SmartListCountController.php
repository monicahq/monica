<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Enums\ApiKeyScopeEnum;
use App\Exceptions\FilterTimedOut;
use App\Helpers\FilterDefinition;
use App\Helpers\FilterQuery;
use App\Http\Controllers\Controller;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class SmartListCountController extends Controller
{
    public function show(Request $request, string $vault, string $smartList): JsonResponse
    {
        $smartList = $this->smartList($this->vault($request, $vault), $smartList);
        $definition = $smartList->definitionFor($request->user(), $this->reachesSensitiveFields($request->user()));

        $refusal = $this->refusal($request->user(), $smartList, $definition);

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

    private function refusal(User $user, SmartList $smartList, FilterDefinition $definition): ?JsonResponse
    {
        if (! $definition->isOnHold()) {
            return null;
        }

        if (! $smartList->definitionFor($user)->isOnHold()) {
            return response()->json(['message' => __('This list reads a sensitive field, so it needs an API key with the sensitive fields scope.')], 403);
        }

        return response()->json(['message' => __('This list is on hold until its conditions are corrected.'), 'issues' => $definition->issues()], 409);
    }

    private function vault(Request $request, string $address): Vault
    {
        return $request->user()->account->vaults()
            ->addressedBy($address)
            ->firstOrFail();
    }

    private function smartList(Vault $vault, string $uuid): SmartList
    {
        return SmartList::query()
            ->where('vault_id', $vault->id)
            ->where('uuid', $uuid)
            ->with('vault')
            ->firstOrFail();
    }

    private function reachesSensitiveFields(User $user): bool
    {
        $token = $user->currentAccessToken();

        if (! $token instanceof PersonalAccessToken) {
            return false;
        }

        return in_array(ApiKeyScopeEnum::SensitiveFields->value, $token->abilities ?? [], true);
    }
}
