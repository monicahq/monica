<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Models\IntegrationCall;
use App\Models\Notification;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Task;
use App\Models\TaskGeneration;
use Illuminate\Database\Eloquent\Builder;

/**
 * Remove reminders for good, the ones in the trash included, with their dates, the notifications they
 * produced and their name in the integration history.
 */
class EraseReminders
{
    /** @param  Builder<Reminder>  $reminders  asked with the trashed ones */
    public function __construct(
        private readonly Builder $reminders,
    ) {}

    public function execute(): void
    {
        $this->keepTheirTasksHidden();

        IntegrationCall::query()
            ->where('subject_type', new Reminder()->getMorphClass())
            ->whereIn('subject_id', $this->reminders->clone()->select('id'))
            ->whereNotNull('subject_label')
            ->update(['subject_label' => null]);

        Notification::query()
            ->where('notifiable_type', ReminderOccurrence::class)
            ->whereIn('notifiable_id', ReminderOccurrence::query()->whereIn('reminder_id', $this->reminders->clone()->select('id'))->select('id'))
            ->delete();

        $this->reminders->clone()->forceDelete();
    }

    private function keepTheirTasksHidden(): void
    {
        $tasks = TaskGeneration::query()
            ->whereIn('reminder_id', $this->reminders->clone()->readingASensitiveField()->select('id'))
            ->whereNotNull('task_id')
            ->pluck('task_id');

        if ($tasks->isNotEmpty()) {
            Task::query()->whereIn('id', $tasks)->toBase()->update(['is_sensitive' => true]);
        }
    }
}
