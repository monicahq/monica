<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Helpers\VaultPeople;
use App\Jobs\LogUserAction;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Add people to those expected to do a task, whatever its status. Somebody already there stays as
 * they were, and one person refused adds nobody.
 */
class AssignTask
{
    /** @param  list<int|string>  $assignees  ids of the people */
    public function __construct(
        private readonly User $user,
        private readonly Task $task,
        private readonly array $assignees,
    ) {}

    public function execute(): Task
    {
        $this->validate();

        if ($this->assign()) {
            $this->log();
        }

        return $this->task;
    }

    private function validate(): void
    {
        if ($this->task->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This task is in another account.');
        }
    }

    private function assign(): bool
    {
        $people = app(VaultPeople::class)->named($this->task->vault, $this->assignees);

        $assignments = DB::transaction(fn (): Collection => $people->map(
            fn (User $person): TaskAssignment => $this->task->assignments()->firstOrCreate(['user_id' => $person->id], ['assigned_by_user_id' => $this->user->id]),
        ));

        $this->task->unsetRelation('assignees')->unsetRelation('assignments');

        return $assignments->contains(fn (TaskAssignment $assignment): bool => $assignment->wasRecentlyCreated);
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TaskAssigneesUpdate,
            vault: $this->task->vault,
            loggable: $this->task,
        );
    }
}
