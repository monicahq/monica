<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Enums\TaskRelationshipTypeEnum;
use App\Models\Concerns\HasUuids;
use Carbon\CarbonImmutable;
use Database\Factories\TaskRelationshipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

/**
 * Two tasks of one vault, related or one blocking the other.
 *
 * It is stored once. For `blocks`, `task_id` is the task that comes first; for `relates_to`, it is the
 * one with the smaller id, so asking twice from either side finds the same row.
 *
 * @property int $id
 * @property string $uuid
 * @property int $task_id
 * @property int $related_task_id
 * @property TaskRelationshipTypeEnum $type
 * @property int|null $created_by_user_id
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Task $task
 * @property-read Task $relatedTask
 * @property-read User|null $createdBy
 */
#[RouteKey('uuid')]
#[Fillable([
    'task_id',
    'related_task_id',
    'type',
    'created_by_user_id',
])]
class TaskRelationship extends Model
{
    /** @use HasFactory<TaskRelationshipFactory> */
    use HasFactory;

    use HasUuids;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'type' => TaskRelationshipTypeEnum::class,
        ];
    }

    /**
     * Get the first of the two tasks.
     *
     * @return BelongsTo<Task, $this>
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Get the second of the two tasks.
     *
     * @return BelongsTo<Task, $this>
     */
    public function relatedTask(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'related_task_id');
    }

    /**
     * Get who related them.
     *
     * @return BelongsTo<User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
