<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\TaskStatusEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

/**
 * Say a task is done, for everybody it is assigned to. Asked twice, it keeps who completed it first
 * and when. A cancelled task has to be reopened before.
 */
class CompleteTask
{
    public function __construct(
        private readonly User $user,
        private readonly Task $task,
    ) {}

    public function execute(): Task
    {
        $this->validate();

        if ($this->complete()) {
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

    private function complete(): bool
    {
        $changed = Task::query()
            ->whereKey($this->task->id)
            ->where('status', TaskStatusEnum::Pending)
            ->update([
                'status' => TaskStatusEnum::Completed,
                'completed_by_user_id' => $this->user->id,
                'completed_at' => now(),
            ]);

        $this->task->refresh();

        if ($this->task->status !== TaskStatusEnum::Completed) {
            throw ValidationException::withMessages(['status' => __('This task is cancelled. Reopen it before completing it.')]);
        }

        return $changed === 1;
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TaskCompletion,
            vault: $this->task->vault,
            loggable: $this->task,
        );
    }
}
