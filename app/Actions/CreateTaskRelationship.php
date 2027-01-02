<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\TaskRelationshipTypeEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Task;
use App\Models\TaskRelationship;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Relate two tasks of one vault, or say one of them comes first. Asked twice, it changes nothing.
 *
 * Tasks that come before one another in a circle are refused. The vault is locked first, then the
 * relationship is written, then the tasks are walked, so of two requests that would each close half
 * of a circle, the second sees what the first wrote. Writing before reading is what makes SQLite,
 * which ignores the lock, take its own.
 */
class CreateTaskRelationship
{
    private TaskRelationship $relationship;

    private Task $first;

    private Task $second;

    private TaskRelationshipTypeEnum $storedType;

    public function __construct(
        private readonly User $user,
        private readonly Task $task,
        private readonly Task $relatedTask,
        private readonly TaskRelationshipTypeEnum $type,
    ) {}

    public function execute(): TaskRelationship
    {
        $this->validate();
        $this->order();

        DB::transaction(function (): void {
            Vault::query()->whereKey($this->task->vault_id)->lockForUpdate()->first();

            $this->relate();
            $this->refuseACircle();
        });

        if ($this->relationship->wasRecentlyCreated) {
            $this->log();
        }

        return $this->relationship;
    }

    private function validate(): void
    {
        if ($this->task->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This task is in another account.');
        }

        if ($this->relatedTask->vault_id !== $this->task->vault_id) {
            throw new ModelNotFoundException('These tasks are in two vaults.');
        }

        if ($this->relatedTask->id === $this->task->id) {
            throw ValidationException::withMessages(['related_task' => __('A task cannot be related to itself.')]);
        }
    }

    private function order(): void
    {
        $this->storedType = $this->type === TaskRelationshipTypeEnum::RelatesTo
            ? TaskRelationshipTypeEnum::RelatesTo
            : TaskRelationshipTypeEnum::Blocks;

        $isReversed = $this->type === TaskRelationshipTypeEnum::BlockedBy
            || ($this->type === TaskRelationshipTypeEnum::RelatesTo && $this->relatedTask->id < $this->task->id);

        [$this->first, $this->second] = $isReversed
            ? [$this->relatedTask, $this->task]
            : [$this->task, $this->relatedTask];
    }

    private function relate(): void
    {
        $this->relationship = TaskRelationship::query()->firstOrCreate([
            'task_id' => $this->first->id,
            'related_task_id' => $this->second->id,
            'type' => $this->storedType,
        ], [
            'created_by_user_id' => $this->user->id,
        ]);
    }

    private function refuseACircle(): void
    {
        if (! $this->relationship->wasRecentlyCreated || $this->storedType !== TaskRelationshipTypeEnum::Blocks) {
            return;
        }

        $seen = [];
        $next = [$this->second->id];

        while ($next !== []) {
            if (in_array($this->first->id, $next, true)) {
                throw ValidationException::withMessages(['related_task' => __('These tasks would end up waiting for one another.')]);
            }

            $seen += array_fill_keys($next, true);

            $next = TaskRelationship::query()
                ->where('type', TaskRelationshipTypeEnum::Blocks)
                ->whereIn('task_id', $next)
                ->distinct()
                ->pluck('related_task_id')
                ->reject(fn (int $id): bool => isset($seen[$id]))
                ->values()
                ->all();
        }
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TaskRelationshipCreation,
            vault: $this->task->vault,
            loggable: $this->task,
        );
    }
}
