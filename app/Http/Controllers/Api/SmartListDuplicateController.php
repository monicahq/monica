<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\DuplicateSmartList;
use App\Enums\ApiKeyScopeEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\SmartListResource;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class SmartListDuplicateController extends Controller
{
    public function create(Request $request, string $vault, string $smartList): JsonResponse
    {
        $vault = $this->vault($request, $vault);

        $copy = new DuplicateSmartList(
            user: $request->user(),
            smartList: $this->smartList($vault, $smartList),
        )->execute();

        return new SmartListResource($this->smartList($vault, $copy->uuid), reachesSensitiveFields: $this->reachesSensitiveFields($request->user()))
            ->response()
            ->setStatusCode(201);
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
