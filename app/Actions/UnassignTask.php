<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Remove one person from those expected to do a task, whatever its status. Somebody who was not there
 * changes nothing.
 */
class UnassignTask
{
    public function __construct(
        private readonly User $user,
        private readonly Task $task,
        private readonly User $person,
    ) {}

    public function execute(): Task
    {
        $this->validate();

        if ($this->task->assignments()->where('user_id', $this->person->id)->delete() > 0) {
            $this->log();
        }

        $this->task->unsetRelation('assignees')->unsetRelation('assignments');

        return $this->task;
    }

    private function validate(): void
    {
        if ($this->task->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This task is in another account.');
        }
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
