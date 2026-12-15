<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\User;
use App\Models\ValueList;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Delete a value list, and the choices it held with it.
 */
class DestroyValueList
{
    private string $name;

    public function __construct(
        private readonly User $user,
        private readonly ValueList $valueList,
    ) {}

    public function execute(): void
    {
        $this->validate();
        $this->destroy();
        $this->log();
    }

    private function validate(): void
    {
        if ($this->valueList->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This value list is in another account.');
        }

        $this->user->authorize('delete', $this->valueList);
    }

    private function destroy(): void
    {
        $this->name = $this->valueList->name;

        DB::transaction(function (): void {
            $this->valueList->items()->delete();
            $this->valueList->delete();
        });
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::ValueListDeletion,
            parameters: ['name' => $this->name],
            loggable: $this->valueList,
        );
    }
}
