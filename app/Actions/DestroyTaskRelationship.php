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
use App\Models\TaskRelationship;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Remove what links two tasks. Both of them stay.
 */
class DestroyTaskRelationship
{
    public function __construct(
        private readonly User $user,
        private readonly Task $task,
        private readonly TaskRelationship $relationship,
    ) {}

    public function execute(): void
    {
        $this->validate();
        $this->relationship->delete();
        $this->log();
    }

    private function validate(): void
    {
        if ($this->task->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This task is in another account.');
        }

        if (! in_array($this->task->id, [$this->relationship->task_id, $this->relationship->related_task_id], true)) {
            throw new ModelNotFoundException('This relationship is between two other tasks.');
        }
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TaskRelationshipDeletion,
            vault: $this->task->vault,
            loggable: $this->task,
        );
    }
}
