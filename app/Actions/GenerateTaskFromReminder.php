<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\TaskLinkKindEnum;
use App\Helpers\VaultPeople;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Task;
use App\Models\TaskGeneration;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Create the task a reminder asks for on one of its days, named after it, due that day and linked to
 * the record it is about. Nobody is its author. The day is written first, in the same transaction, so
 * asking again for a day already done creates nothing, even once its task is deleted.
 */
class GenerateTaskFromReminder
{
    private Reminder $reminder;

    private Task $task;

    public function __construct(
        private readonly ReminderOccurrence $occurrence,
    ) {}

    public function execute(): ?Task
    {
        $this->reminder = $this->occurrence->reminder()->firstOrFail();

        return DB::transaction(function (): ?Task {
            if (! $this->claimTheDay()) {
                return null;
            }

            $this->create();
            $this->link();
            $this->assign();

            return $this->task;
        });
    }

    private function claimTheDay(): bool
    {
        return TaskGeneration::query()->insertOrIgnore([
            'reminder_id' => $this->reminder->id,
            'local_date' => $this->occurrence->local_date->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]) === 1;
    }

    private function create(): void
    {
        $this->task = Task::query()->create([
            'account_id' => $this->reminder->account_id,
            'vault_id' => $this->reminder->vault_id,
            'title' => $this->reminder->name,
            'due_date' => $this->occurrence->local_date,
            'is_sensitive' => Reminder::query()->whereKey($this->reminder->id)->readingASensitiveField()->exists(),
        ]);

        TaskGeneration::query()
            ->where('reminder_id', $this->reminder->id)
            ->where('local_date', $this->occurrence->local_date->toDateString())
            ->update(['task_id' => $this->task->id]);
    }

    private function link(): void
    {
        if (TaskLinkKindEnum::fromMorphClass($this->reminder->remindable_type) === null) {
            return;
        }

        $this->task->links()->create([
            'linkable_type' => $this->reminder->remindable_type,
            'linkable_id' => $this->reminder->remindable_id,
        ]);
    }

    private function assign(): void
    {
        $people = $this->reminder->taskAssignees()->get()
            ->filter(fn (User $person): bool => app(VaultPeople::class)->includes($this->reminder->vault, $person));

        $this->task->assignments()->createMany($people->map(fn (User $person): array => ['user_id' => $person->id]));
    }
}
