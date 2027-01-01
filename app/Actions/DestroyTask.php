<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Delete a task for good, with its assignments, its links, its relationships and its reminders. The
 * records it was linked to and the tasks it was related to stay.
 */
class DestroyTask
{
    public function __construct(
        private readonly User $user,
        private readonly Task $task,
    ) {}

    public function execute(): void
    {
        $this->validate();

        DB::transaction(function (): void {
            new EraseReminders(
                Reminder::withTrashed()->where('remindable_type', $this->task->getMorphClass())->where('remindable_id', $this->task->id),
            )->execute();

            $this->task->delete();
        });

        $this->log();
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
            action: UserActionEnum::TaskDeletion,
            vault: $this->task->vault,
            loggable: $this->task,
        );
    }
}
