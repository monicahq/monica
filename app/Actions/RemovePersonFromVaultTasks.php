<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\TaskAssignment;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Take somebody off every task of a vault they no longer have access to. The tasks stay, with what the
 * history says they did, and nobody is put in their place.
 */
class RemovePersonFromVaultTasks
{
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly User $person,
    ) {}

    public function execute(): void
    {
        $this->validate();

        DB::transaction(function (): void {
            $this->unassign();
        });

        $this->log();
    }

    private function validate(): void
    {
        if ($this->vault->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This vault is in another account.');
        }
    }

    private function unassign(): void
    {
        TaskAssignment::query()
            ->where('user_id', $this->person->id)
            ->whereHas('task', fn (Builder $task): Builder => $task->where('vault_id', $this->vault->id))
            ->delete();
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TaskPersonRemoval,
            vault: $this->vault,
            parameters: ['name' => $this->person->name, 'vault' => $this->vault->name],
            loggable: $this->vault,
        );
    }
}
