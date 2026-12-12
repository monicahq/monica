<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\UpdateSmartListView;
use App\Enums\ContactSortEnum;
use App\Enums\SortDirectionEnum;
use App\Http\Controllers\Controller;
use App\Models\SmartList;
use App\Models\Vault;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SmartListViewController extends Controller
{
    public function update(Request $request, Vault $vault, SmartList $smartList): RedirectResponse
    {
        $validated = $request->validate([
            'sort' => ['nullable', Rule::enum(ContactSortEnum::class)],
            'direction' => ['nullable', Rule::enum(SortDirectionEnum::class)],
            'shown_column_ids' => ['nullable', 'array'],
            'shown_column_ids.*' => ['integer'],
        ]);

        $shown = array_map(intval(...), $validated['shown_column_ids'] ?? []);
        $hidden = $vault->contactListColumns()->pluck('id')
            ->map(fn (mixed $id): int => (int) $id)
            ->reject(fn (int $id): bool => in_array($id, $shown, true))
            ->values()
            ->all();

        new UpdateSmartListView(
            user: $request->user(),
            smartList: $smartList,
            sort: isset($validated['sort']) ? ContactSortEnum::from($validated['sort']) : $smartList->sort,
            direction: isset($validated['direction']) ? SortDirectionEnum::from($validated['direction']) : $smartList->direction,
            hiddenColumnIds: $hidden,
        )->execute();

        return redirect()->route('smartLists.show', ['vault' => $vault, 'smartList' => $smartList])
            ->with('status', __('The list shows the columns you chose.'));
    }
}
