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
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Change what a task says: its title, its description and the day it is due.
 */
class UpdateTask
{
    use ChecksTaskText;

    public function __construct(
        private readonly User $user,
        private readonly Task $task,
        private readonly string $title,
        private readonly ?string $description,
        private readonly ?CarbonImmutable $dueDate,
    ) {}

    public function execute(): Task
    {
        $this->validate();
        $this->update();
        $this->log();

        return $this->task;
    }

    private function validate(): void
    {
        if ($this->task->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This task is in another account.');
        }
    }

    private function update(): void
    {
        $this->task->update([
            'title' => $this->checkedTitle($this->title),
            'description' => $this->checkedDescription($this->description),
            'due_date' => $this->dueDate,
        ]);
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TaskUpdate,
            vault: $this->task->vault,
            loggable: $this->task,
        );
    }
}
