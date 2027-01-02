<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\TaskLinkKindEnum;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Task;
use App\Models\TaskLink;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

/**
 * Say a task concerns a record of its vault: a person, a possession, a note and so on. A record that
 * cannot be seen is refused in the words used for one that does not exist.
 */
class LinkTaskToRecord
{
    private TaskLink $link;

    private Model $record;

    public function __construct(
        private readonly User $user,
        private readonly Task $task,
        private readonly string $type,
        private readonly string $id,
    ) {}

    public function execute(): TaskLink
    {
        $this->validate();
        $this->link();
        $this->log();

        return $this->link;
    }

    private function validate(): void
    {
        if ($this->task->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This task is in another account.');
        }

        $kind = TaskLinkKindEnum::tryFrom($this->type);

        if ($kind === null || ! $kind->isAvailableFor($this->user->account)) {
            throw ValidationException::withMessages(['type' => __('A task cannot be linked to this kind of record.')]);
        }

        $this->record = $kind->find($this->task->vault, $this->id)
            ?? throw ValidationException::withMessages(['id' => __('That record does not exist.')]);
    }

    private function link(): void
    {
        $this->link = $this->task->links()->firstOrCreate([
            'linkable_type' => $this->record->getMorphClass(),
            'linkable_id' => $this->record->getKey(),
        ], [
            'created_by_user_id' => $this->user->id,
        ]);

        if (! $this->link->wasRecentlyCreated) {
            throw ValidationException::withMessages(['id' => __('This task is already linked to that record.')]);
        }
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TaskLinkCreation,
            vault: $this->task->vault,
            loggable: $this->task,
        );
    }
}
