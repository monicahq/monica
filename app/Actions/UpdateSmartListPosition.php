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
 * Move a smart list in the order of its vault. A position past the end puts it last, and the
 * lists keep their positions from one upward without a gap.
 */
class UpdateSmartListPosition
{
    public function __construct(
        private readonly User $user,
        private readonly SmartList $smartList,
        private readonly int $position,
    ) {}

    public function execute(): SmartList
    {
        $this->validate();
        $this->update();
        $this->log();

        return $this->smartList->refresh();
    }

    private function validate(): void
    {
        if ($this->smartList->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This list is in another account.');
        }
    }

    private function update(): void
    {
        $smartLists = $this->smartList->vault->smartLists()
            ->get()
            ->reject(fn (SmartList $smartList): bool => $smartList->is($this->smartList))
            ->values();

        $smartLists->splice(max(0, $this->position - 1), 0, [$this->smartList]);

        DB::transaction(function () use ($smartLists): void {
            $smartLists->each(function (SmartList $smartList, int $index): void {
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
            action: UserActionEnum::SmartListPositionUpdate,
            parameters: ['name' => $this->smartList->name],
            loggable: $this->smartList,
        );
    }
}
