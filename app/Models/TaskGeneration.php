<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\TaskGenerationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * One day of a reminder for which a task was created. It outlives the task, so a task somebody
 * deleted is never created again, and the pair of reminder and day is unique, so two workers on the
 * same day leave one task.
 *
 * @property int $id
 * @property int $reminder_id
 * @property int|null $task_id
 * @property CarbonImmutable $local_date
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Reminder $reminder
 * @property-read Task|null $task
 */
#[Fillable([
    'reminder_id',
    'task_id',
    'local_date',
])]
class TaskGeneration extends Model
{
    /** @use HasFactory<TaskGenerationFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'local_date' => 'immutable_date',
        ];
    }

    /**
     * Get the reminder that created the task, in the trash or not.
     *
     * @return BelongsTo<Reminder, $this>
     */
    public function reminder(): BelongsTo
    {
        return $this->belongsTo(Reminder::class)->withTrashed();
    }

    /**
     * Get the task created that day.
     *
     * @return BelongsTo<Task, $this>
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Store the day as a day and nothing else, whatever the driver, so that it compares with the day
     * of a {@see ReminderOccurrence}.
     *
     * @return Attribute<never, string>
     */
    protected function localDate(): Attribute
    {
        return Attribute::make(
            set: fn (mixed $value): string => CarbonImmutable::parse($value)->format('Y-m-d'),
        );
    }
}
