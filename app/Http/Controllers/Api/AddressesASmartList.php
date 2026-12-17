<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Enums\ApiKeyScopeEnum;
use App\Helpers\FilterDefinition;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Finds the vault and the smart list an API request addresses inside the key's account, and says
 * whether the key may read sensitive fields and why a list on hold is refused.
 */
trait AddressesASmartList
{
    private function sensitiveRefusal(FilterDefinition $definition): ?JsonResponse
    {
        return $definition->accessDenied
            ? response()->json(['message' => __('This list reads a sensitive field, so it needs an API key with the sensitive fields scope.')], 403)
            : null;
    }

    private function onHoldRefusal(FilterDefinition $definition): ?JsonResponse
    {
        if (! $definition->isOnHold()) {
            return null;
        }

        return $this->sensitiveRefusal($definition)
            ?? response()->json(['message' => __('This list is on hold until its conditions are corrected.'), 'issues' => $definition->issues()], 409);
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
            ->firstOrFail()
            ->setRelation('vault', $vault);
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
