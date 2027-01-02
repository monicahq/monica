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
use Illuminate\Support\Facades\DB;

/**
 * Decide everybody who is expected to do a task, whatever its status. Whoever stays keeps the trace
 * of who assigned them, and asking twice changes nothing.
 */
class SetTaskAssignees
{
    /** @param  list<int|string>  $assignees  ids of the people, nobody when empty */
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
        $wanted = app(VaultPeople::class)->named($this->task->vault, $this->assignees)->pluck('id')->all();

        $hasChanged = DB::transaction(function () use ($wanted): bool {
            $removed = $this->task->assignments()->whereNotIn('user_id', $wanted)->delete();

            $added = collect($wanted)
                ->map(fn (int $id): TaskAssignment => $this->task->assignments()->firstOrCreate(['user_id' => $id], ['assigned_by_user_id' => $this->user->id]))
                ->contains(fn (TaskAssignment $assignment): bool => $assignment->wasRecentlyCreated);

            return $removed > 0 || $added;
        });

        $this->task->unsetRelation('assignees')->unsetRelation('assignments');

        return $hasChanged;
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
