<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\UpdateSmartListView;
use App\Enums\ContactSortEnum;
use App\Enums\SortDirectionEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\SmartListResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SmartListViewController extends Controller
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
            hiddenColumnIds: array_key_exists('hidden_column_ids', $validated) ? array_values(array_map(intval(...), $validated['hidden_column_ids'])) : $vault->contactListColumns()->whereKey($smartList->hidden_column_ids ?? [])->pluck('id')->all(),
        )->execute();

        return new SmartListResource($smartList, $definition)->response();
    }
}
