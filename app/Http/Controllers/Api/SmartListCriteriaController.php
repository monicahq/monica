<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Enums\ApiKeyScopeEnum;
use App\Helpers\FilterCatalogue;
use App\Helpers\FilterScope;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class SmartListCriteriaController extends Controller
{
    public function index(Request $request, string $vault): JsonResponse
    {
        $vault = $this->vault($request, $vault);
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

    private function vault(Request $request, string $address): Vault
    {
        return $request->user()->account->vaults()
            ->addressedBy($address)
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
