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

/**
 * Copy a smart list, conditions, templates and view included, and place the copy last. Its
 * definition is copied as it stands, even when it is on hold, so the copy can be corrected.
 */
class DuplicateSmartList
{
    private SmartList $copy;

    public function __construct(
        private readonly User $user,
        private readonly SmartList $smartList,
    ) {}

    public function execute(): SmartList
    {
        $this->validate();
        $this->duplicate();
        $this->log();

        return $this->copy;
    }

    private function validate(): void
    {
        if ($this->smartList->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This list is in another account.');
        }
    }

    private function duplicate(): void
    {
        $this->copy = $this->smartList->replicate(['uuid']);
        $this->copy->name = mb_substr(__(':name (copy)', ['name' => $this->smartList->name]), 0, 255);
        $this->copy->position = (int) SmartList::query()->where('vault_id', $this->smartList->vault_id)->max('position') + 1;
        $this->copy->save();
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::SmartListDuplication,
            parameters: ['name' => $this->smartList->name],
            loggable: $this->copy,
        );
    }
}
