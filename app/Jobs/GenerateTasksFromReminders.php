<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use App\Actions\GenerateTaskFromReminder;
use App\Models\ReminderOccurrence;
use App\Models\TaskGeneration;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Creates the task of every date that fell due for a reminder asking for one, every five minutes. It
 * stands apart from the sending of reminders because a date already answered, or that no channel
 * announced, still asks for its task. A date missed while nothing ran keeps its own day.
 */
class GenerateTasksFromReminders implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    /** How long the lock may outlive a worker that died holding it. */
    public int $uniqueFor = 900;

    public function handle(): void
    {
        $created = 0;

        ReminderOccurrence::query()
            ->where('scheduled_for', '<=', now())
            ->whereNull('cancelled_at')
            ->whereHas('vault')
            ->whereHas('reminder', fn (Builder $reminder): Builder => $reminder
                ->whereColumn('requires_action_from', '<=', 'reminder_occurrences.scheduled_for'))
            ->whereNotExists(TaskGeneration::query()
                ->whereColumn('task_generations.reminder_id', 'reminder_occurrences.reminder_id')
                ->whereColumn('task_generations.local_date', 'reminder_occurrences.local_date'))
            ->chunkById(200, function ($occurrences) use (&$created): void {
                foreach ($occurrences as $occurrence) {
                    try {
                        $created += new GenerateTaskFromReminder(occurrence: $occurrence)->execute() === null ? 0 : 1;
                    } catch (Throwable $e) {
                        report($e);
                    }
                }
            });

        Log::info('Created the tasks reminders asked for.', ['created' => $created]);
    }
}
