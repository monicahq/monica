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
use App\Models\TaskLink;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Say a task no longer concerns a record. Both of them stay.
 */
class UnlinkTaskFromRecord
{
    public function __construct(
        private readonly User $user,
        private readonly Task $task,
        private readonly TaskLink $link,
    ) {}

    public function execute(): void
    {
        $this->validate();
        $this->link->delete();
        $this->log();
    }

    private function validate(): void
    {
        if ($this->task->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This task is in another account.');
        }

        if ($this->link->task_id !== $this->task->id) {
            throw new ModelNotFoundException('This link belongs to another task.');
        }
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TaskLinkDeletion,
            vault: $this->task->vault,
            loggable: $this->task,
        );
    }
}
