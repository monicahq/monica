<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Notification;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Take somebody off every task of a vault they no longer have access to, off the tasks its reminders
 * will create, and off the reminders about tasks, the notifications not sent yet included. The tasks stay, with what the history says they did,
 * and nobody is put in their place.
 */
class RemovePersonFromVaultTasks
{
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly User $person,
    ) {}

    public function execute(): void
    {
        $this->validate();

        DB::transaction(function (): void {
            $this->unassign();
            $this->stopNotifying();
        });

        $this->log();
    }

    private function validate(): void
    {
        if ($this->vault->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This vault is in another account.');
        }
    }

    private function unassign(): void
    {
        TaskAssignment::query()
            ->where('user_id', $this->person->id)
            ->whereHas('task', fn (Builder $task): Builder => $task->where('vault_id', $this->vault->id))
            ->delete();

        DB::table('reminder_task_assignees')
            ->where('user_id', $this->person->id)
            ->whereIn('reminder_id', Reminder::withTrashed()->where('vault_id', $this->vault->id)->select('id'))
            ->delete();
    }

    private function stopNotifying(): void
    {
        $reminders = Reminder::withTrashed()
            ->where('vault_id', $this->vault->id)
            ->where('remindable_type', new Task()->getMorphClass());

        DB::table('reminder_recipients')
            ->where('user_id', $this->person->id)
            ->whereIn('reminder_id', $reminders->clone()->select('id'))
            ->delete();

        Notification::query()
            ->where('user_id', $this->person->id)
            ->where('notifiable_type', ReminderOccurrence::class)
            ->whereIn('notifiable_id', ReminderOccurrence::query()->whereIn('reminder_id', $reminders->clone()->select('id'))->select('id'))
            ->whereNull('sent_at')
            ->whereNull('failed_at')
            ->update([
                'failed_at' => now(),
                'failure_reason' => __('The person it is for no longer receives this reminder.'),
                'updated_at' => now(),
            ]);
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TaskPersonRemoval,
            vault: $this->vault,
            parameters: ['name' => $this->person->name, 'vault' => $this->vault->name],
            loggable: $this->vault,
        );
    }
}
