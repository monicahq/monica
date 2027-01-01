<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\TaskStatusEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Say a task will not be done, and silence its reminders. Asked twice, it keeps who cancelled it first
 * and when. A completed task has to be reopened before.
 */
class CancelTask
{
    public function __construct(
        private readonly User $user,
        private readonly Task $task,
    ) {}

    public function execute(): Task
    {
        $this->validate();

        $hasChanged = DB::transaction(function (): bool {
            $hasChanged = $this->cancel();

            if ($hasChanged) {
                new DeactivateReminders(user: $this->user, subject: $this->task, reason: ReminderInactiveReasonEnum::TaskClosed, writesToLog: false)->execute();
            }

            return $hasChanged;
        });

        if ($hasChanged) {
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

    private function cancel(): bool
    {
        $changed = Task::query()
            ->whereKey($this->task->id)
            ->where('status', TaskStatusEnum::Pending)
            ->update([
                'status' => TaskStatusEnum::Cancelled,
                'cancelled_by_user_id' => $this->user->id,
                'cancelled_at' => now(),
            ]);

        $this->task->refresh();

        if ($this->task->status !== TaskStatusEnum::Cancelled) {
            throw ValidationException::withMessages(['status' => __('This task is completed. Reopen it before cancelling it.')]);
        }

        return $changed === 1;
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TaskCancellation,
            vault: $this->task->vault,
            loggable: $this->task,
        );
    }
}
