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
 * Bring a completed or cancelled task back to pending, forgetting who closed it and when. Its
 * reminders start again with their later dates, the missed ones staying missed.
 */
class ReopenTask
{
    public function __construct(
        private readonly User $user,
        private readonly Task $task,
    ) {}

    public function execute(): Task
    {
        $this->validate();

        DB::transaction(function (): void {
            $this->reopen();

            new ReactivateReminders(user: $this->user, subject: $this->task, reason: ReminderInactiveReasonEnum::TaskClosed, writesToLog: false)->execute();
        });

        $this->log();

        return $this->task;
    }

    private function validate(): void
    {
        if ($this->task->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This task is in another account.');
        }
    }

    private function reopen(): void
    {
        $changed = Task::query()
            ->whereKey($this->task->id)
            ->whereIn('status', [TaskStatusEnum::Completed, TaskStatusEnum::Cancelled])
            ->update([
                'status' => TaskStatusEnum::Pending,
                'completed_by_user_id' => null,
                'completed_at' => null,
                'cancelled_by_user_id' => null,
                'cancelled_at' => null,
            ]);

        if ($changed === 0) {
            throw ValidationException::withMessages(['status' => __('This task is already pending.')]);
        }

        $this->task->refresh();
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TaskReopening,
            vault: $this->task->vault,
            loggable: $this->task,
        );
    }
}
