<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\UpdateSmartListView;
use App\Enums\ApiKeyScopeEnum;
use App\Enums\ContactSortEnum;
use App\Enums\SortDirectionEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\SmartListResource;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Laravel\Sanctum\PersonalAccessToken;

class SmartListViewController extends Controller
{
    public function update(Request $request, string $vault, string $smartList): JsonResponse
    {
        $vault = $this->vault($request, $vault);
        $smartList = $this->smartList($vault, $smartList);
        $validated = $request->validate([
            'sort' => ['nullable', 'string', Rule::in(ContactSortEnum::values())],
            'direction' => ['nullable', 'string', Rule::enum(SortDirectionEnum::class)],
            'hidden_column_ids' => ['sometimes', 'array'],
            'hidden_column_ids.*' => ['integer'],
        ]);

        new UpdateSmartListView(
            user: $request->user(),
            smartList: $smartList,
            sort: array_key_exists('sort', $validated) ? ContactSortEnum::tryFrom((string) $validated['sort']) : $smartList->sort,
            direction: array_key_exists('direction', $validated) ? SortDirectionEnum::tryFrom((string) $validated['direction']) : $smartList->direction,
            hiddenColumnIds: array_key_exists('hidden_column_ids', $validated) ? array_values(array_map(intval(...), $validated['hidden_column_ids'])) : ($smartList->hidden_column_ids ?? []),
        )->execute();

        return new SmartListResource($this->smartList($vault, $smartList->uuid), reachesSensitiveFields: $this->reachesSensitiveFields($request->user()))->response();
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
