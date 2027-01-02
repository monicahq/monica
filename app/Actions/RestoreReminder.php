<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\ReminderOccurrenceCancelledReasonEnum;
use App\Enums\TaskStatusEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\CannotRestoreFromTheTrash;
use App\Jobs\LogUserAction;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Bring a reminder back from the vault's trash, with the upcoming dates its deletion cancelled. A
 * reminder about a task closed since stays silent until the task is reopened.
 */
class RestoreReminder
{
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly Reminder $reminder,
    ) {}

    public function execute(): void
    {
        $this->validate();
        $this->restore();
        $this->log();
    }

    private function validate(): void
    {
        if ($this->vault->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This vault is in another account.');
        }

        if ($this->reminder->account_id !== $this->user->account_id || $this->reminder->vault_id !== $this->vault->id) {
            throw new ModelNotFoundException('This reminder is in another vault.');
        }

        if (! $this->reminder->trashed()) {
            throw new ModelNotFoundException('This reminder is not deleted.');
        }

        if ($this->reminder->field_value_id === null) {
            return;
        }

        $dateAlreadyHasOne = Reminder::query()
            ->where('field_value_id', $this->reminder->field_value_id)
            ->exists();

        if ($dateAlreadyHasOne) {
            throw new CannotRestoreFromTheTrash(__('There is already a reminder on this date.'));
        }
    }

    private function restore(): void
    {
        DB::transaction(function (): void {
            $this->reminder->restoreFromTheTrash();

            new RestoreReminderOccurrences(
                reminder: $this->reminder,
                reason: ReminderOccurrenceCancelledReasonEnum::RuleDeleted,
            )->execute();

            $this->reminder->schedule_revision++;
            $this->reminder->schedule_changed_at = now();
            $this->reminder->save();

            new GenerateReminderOccurrences(reminder: $this->reminder)->execute();
            $this->followTheTask();
        });
    }

    private function followTheTask(): void
    {
        $task = $this->reminder->remindable;

        if (! $task instanceof Task) {
            return;
        }

        if ($task->status === TaskStatusEnum::Pending) {
            new ReactivateReminders(user: $this->user, subject: $this->reminder, reason: ReminderInactiveReasonEnum::TaskClosed, writesToLog: false)->execute();

            return;
        }

        new DeactivateReminders(user: $this->user, subject: $this->reminder, reason: ReminderInactiveReasonEnum::TaskClosed, writesToLog: false)->execute();
    }

    private function log(): void
    {
        $isAboutATask = $this->reminder->remindable instanceof Task;

        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: $isAboutATask ? UserActionEnum::TaskReminderCreation : UserActionEnum::ReminderRestoration,
            vault: $this->vault,
            parameters: $isAboutATask ? null : ['label' => $this->reminder->field->label ?? $this->reminder->name, 'name' => $this->reminder->remindable?->name],
            loggable: $this->reminder,
        );
    }
}
