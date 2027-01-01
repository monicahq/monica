<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Enums\TaskLinkKindEnum;
use App\Models\Concerns\HasUuids;
use Carbon\CarbonImmutable;
use Database\Factories\TaskLinkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * One record a task concerns: a person, a possession, a note, any kind of {@see TaskLinkKindEnum}.
 *
 * The row outlives its record while that record is in the trash, and a daily job removes it once the
 * record is gone for good, so a link is only ever shown through the record it reaches.
 *
 * @property int $id
 * @property string $uuid
 * @property int $task_id
 * @property string $linkable_type
 * @property int $linkable_id
 * @property int|null $created_by_user_id
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Task $task
 * @property-read Contact|Entity|Group|LifeEvent|Possession|KnowledgeNote|KnowledgeList|null $linkable
 * @property-read User|null $createdBy
 */
#[RouteKey('uuid')]
#[Fillable([
    'task_id',
    'linkable_type',
    'linkable_id',
    'created_by_user_id',
])]
class TaskLink extends Model
{
    /** @use HasFactory<TaskLinkFactory> */
    use HasFactory;

    use HasUuids;

    /**
     * Get the task the link belongs to.
     *
     * @return BelongsTo<Task, $this>
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Get the record the task concerns, null while it is in the trash or once it is gone.
     *
     * @return MorphTo<Model, $this>
     */
    public function linkable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Load what naming the records takes, and no more: a note can be long.
     *
     * @param  MorphTo<Model, $this>  $linkable
     */
    public static function namedRecords(MorphTo $linkable): void
    {
        $linkable
            ->morphWith([LifeEvent::class => ['lifeEventType']])
            ->constrain([
                KnowledgeNote::class => fn (Builder $query): Builder => $query->select(['id', 'uuid', 'title']),
                KnowledgeList::class => fn (Builder $query): Builder => $query->select(['id', 'uuid', 'title']),
            ]);
    }

    /**
     * Get the kind of record the task concerns.
     */
    public function kind(): ?TaskLinkKindEnum
    {
        return TaskLinkKindEnum::fromMorphClass($this->linkable_type);
    }

    /**
     * Whether the record is there to be shown: neither in the trash nor gone, and of a kind the
     * account has.
     */
    public function isShownTo(Account $account): bool
    {
        return $this->linkable !== null && $this->kind()?->isAvailableFor($account) === true;
    }

    /**
     * Get who linked it.
     *
     * @return BelongsTo<User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
