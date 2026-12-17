<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\SmartList;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Delete a smart list. Nobody it listed is touched, and the lists left keep their positions
 * without a gap.
 */
class DestroySmartList
{
    public function __construct(
        private readonly User $user,
        private readonly SmartList $smartList,
    ) {}

    public function execute(): void
    {
        $this->validate();
        $this->destroy();
        $this->log();
    }

    private function validate(): void
    {
        if ($this->smartList->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This list is in another account.');
        }
    }

    private function destroy(): void
    {
        DB::transaction(function (): void {
            $this->smartList->delete();

            SmartList::query()
                ->where('vault_id', $this->smartList->vault_id)
                ->orderBy('position')
                ->orderBy('id')
                ->get()
                ->each(function (SmartList $smartList, int $index): void {
                    $smartList->position = $index + 1;
                    $smartList->save();
                });
        });
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::SmartListDeletion,
            parameters: ['name' => $this->smartList->name],
        );
    }
}
