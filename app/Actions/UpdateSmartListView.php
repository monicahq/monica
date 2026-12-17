<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\ContactSortEnum;
use App\Enums\SortDirectionEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\ContactListColumn;
use App\Models\SmartList;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

/**
 * Remember how a smart list is shown: its order and the vault's columns it hides. A list without
 * an order of its own follows the way its reader last sorted the people of the vault.
 */
class UpdateSmartListView
{
    /** @param  list<int>  $hiddenColumnIds */
    public function __construct(
        private readonly User $user,
        private readonly SmartList $smartList,
        private readonly ?ContactSortEnum $sort,
        private readonly ?SortDirectionEnum $direction,
        private readonly array $hiddenColumnIds,
    ) {}

    public function execute(): SmartList
    {
        $this->validate();
        $this->update();
        $this->log();

        return $this->smartList;
    }

    private function validate(): void
    {
        if ($this->smartList->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This list is in another account.');
        }

        $found = ContactListColumn::query()
            ->where('vault_id', $this->smartList->vault_id)
            ->whereIn('id', $this->hiddenColumnIds)
            ->count();

        if ($found !== count(array_unique($this->hiddenColumnIds))) {
            throw ValidationException::withMessages(['hidden_column_ids' => __('Choose columns of this vault.')]);
        }
    }

    private function update(): void
    {
        $this->smartList->update([
            'sort' => $this->sort,
            'direction' => $this->sort === null ? null : ($this->direction ?? SortDirectionEnum::Ascending),
            'hidden_column_ids' => array_values(array_unique($this->hiddenColumnIds)),
        ]);
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::SmartListViewUpdate,
            parameters: ['name' => $this->smartList->name],
            loggable: $this->smartList,
        );
    }
}
