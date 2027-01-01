<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Models;

use App\Enums\TaskRelationshipTypeEnum;
use App\Enums\TaskStatusEnum;
use App\Models\Concerns\HasUuids;
use App\Models\Concerns\ResolvesModelInVault;
use Carbon\CarbonImmutable;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Override;

/**
 * One thing somebody intends to do, kept in a vault next to the records it concerns. It is pending,
 * completed or cancelled, and only reopening it brings it back to pending.
 *
 * Whether it is overdue or blocked is never stored: the first depends on the day it is where the
 * reader lives, the second on the tasks that come before it. Deleting a task is permanent.
 *
 * Its title never reaches the account log nor the integration history.
 *
 * @property int $id
 * @property string $uuid
 * @property int $account_id
 * @property int $vault_id
 * @property string $title
 * @property string|null $description
 * @property TaskStatusEnum $status
 * @property CarbonImmutable|null $due_date
 * @property int|null $created_by_user_id
 * @property int|null $completed_by_user_id
 * @property CarbonImmutable|null $completed_at
 * @property int|null $cancelled_by_user_id
 * @property CarbonImmutable|null $cancelled_at
 * @property bool $is_sensitive
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read string $name
 * @property-read Account $account
 * @property-read Vault $vault
 * @property-read User|null $createdBy
 * @property-read User|null $completedBy
 * @property-read User|null $cancelledBy
 * @property-read Collection<int, TaskAssignment> $assignments
 * @property-read Collection<int, User> $assignees
 * @property-read Collection<int, Task> $blockers
 * @property-read Collection<int, TaskLink> $links
 * @property-read Collection<int, TaskRelationship> $outgoingRelationships
 * @property-read Collection<int, TaskRelationship> $incomingRelationships
 * @property-read Collection<int, Reminder> $reminders
 * @property-read TaskGeneration|null $generation
 */
#[RouteKey('uuid')]
#[Fillable([
    'account_id',
    'vault_id',
    'title',
    'description',
    'status',
    'due_date',
    'created_by_user_id',
    'completed_by_user_id',
    'completed_at',
    'cancelled_by_user_id',
    'cancelled_at',
    'is_sensitive',
])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    use HasUuids;
    use ResolvesModelInVault;

    /** @var array<string, mixed> */
    protected $attributes = [
        'status' => TaskStatusEnum::Pending->value,
        'is_sensitive' => false,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'status' => TaskStatusEnum::class,
            'due_date' => 'immutable_date',
            'completed_at' => 'immutable_datetime',
            'cancelled_at' => 'immutable_datetime',
            'is_sensitive' => 'boolean',
        ];
    }

    /**
     * Get the account the task belongs to.
     *
     * @return BelongsTo<Account, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * Get the vault the task lives in.
     *
     * @return BelongsTo<Vault, $this>
     */
    public function vault(): BelongsTo
    {
        return $this->belongsTo(Vault::class);
    }

    /**
     * Get who created the task.
     *
     * @return BelongsTo<User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * Get who completed the task.
     *
     * @return BelongsTo<User, $this>
     */
    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by_user_id');
    }

    /**
     * Get who cancelled the task.
     *
     * @return BelongsTo<User, $this>
     */
    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by_user_id');
    }

    /**
     * Get who is expected to do the task, with who asked them.
     *
     * @return HasMany<TaskAssignment, $this>
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(TaskAssignment::class);
    }

    /**
     * Get the people expected to do the task, in the order they were assigned.
     *
     * @return BelongsToMany<User, $this>
     */
    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'task_assignments')
            ->withTimestamps()
            ->orderBy('task_assignments.id');
    }

    /**
     * Get the links to the records the task concerns, whether or not each record can be shown.
     *
     * @return HasMany<TaskLink, $this>
     */
    public function links(): HasMany
    {
        return $this->hasMany(TaskLink::class);
    }

    /**
     * Get the relationships in which this task is the first of the two.
     *
     * @return HasMany<TaskRelationship, $this>
     */
    public function outgoingRelationships(): HasMany
    {
        return $this->hasMany(TaskRelationship::class);
    }

    /**
     * Get the relationships in which this task is the second of the two.
     *
     * @return HasMany<TaskRelationship, $this>
     */
    public function incomingRelationships(): HasMany
    {
        return $this->hasMany(TaskRelationship::class, 'related_task_id');
    }

    /**
     * Get the reminders about the task.
     *
     * @return MorphMany<Reminder, $this>
     */
    public function reminders(): MorphMany
    {
        return $this->morphMany(Reminder::class, 'remindable');
    }

    /**
     * Get the day of a reminder the task was created for, when a reminder created it.
     *
     * @return HasOne<TaskGeneration, $this>
     */
    public function generation(): HasOne
    {
        return $this->hasOne(TaskGeneration::class);
    }

    /**
     * Get the tasks that come before this one.
     *
     * @return BelongsToMany<Task, $this>
     */
    public function blockers(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'task_relationships', 'related_task_id', 'task_id')
            ->wherePivot('type', TaskRelationshipTypeEnum::Blocks->value);
    }

    /**
     * Scope the query to the tasks somebody may read. A task created from a sensitive date says as
     * much as the date, so it needs the same right.
     *
     * @param  Builder<$this>  $query
     */
    public function scopeReadableBy(Builder $query, User $reader): void
    {
        if ($reader->reachesSensitiveFields()) {
            return;
        }

        $query->whereNot(fn (Builder $task): Builder => $task->sensitive());
    }

    /**
     * Scope the query to the tasks created from a sensitive date. The mark left when one was created
     * keeps it hidden once its reminder is gone, and the reminder itself is asked because its field may
     * have become sensitive since.
     *
     * @param  Builder<$this>  $query
     */
    public function scopeSensitive(Builder $query): void
    {
        $query->where(fn (Builder $task): Builder => $task
            ->where($task->qualifyColumn('is_sensitive'), true)
            ->orWhereHas('generation.reminder', fn (Builder $reminder): Builder => $reminder->readingASensitiveField()));
    }

    /**
     * Scope the query to the pending tasks that wait for another pending task the reader can see.
     *
     * @param  Builder<$this>  $query
     */
    public function scopeBlocked(Builder $query, User $reader): void
    {
        $query
            ->where($query->qualifyColumn('status'), TaskStatusEnum::Pending)
            ->whereHas('blockers', fn (Builder $blocker): Builder => $blocker
                ->where($blocker->qualifyColumn('status'), TaskStatusEnum::Pending)
                ->readableBy($reader));
    }

    /**
     * Scope the query to load everything a task is shown with, leaving out the related tasks the
     * reader cannot see. The number of queries does not grow with the number of tasks.
     *
     * @param  Builder<$this>  $query
     */
    public function scopeWithDetails(Builder $query, User $reader): void
    {
        $query->with([
            'vault',
            'assignees',
            'createdBy',
            'completedBy',
            'cancelledBy',
            'links.linkable' => TaskLink::namedRecords(...),
            'generation.reminder',
            'outgoingRelationships' => fn (HasMany $relationships): HasMany => $relationships
                ->whereHas('relatedTask', fn (Builder $task): Builder => $task->readableBy($reader))
                ->with('relatedTask:id,uuid,title,status'),
            'incomingRelationships' => fn (HasMany $relationships): HasMany => $relationships
                ->whereHas('task', fn (Builder $task): Builder => $task->readableBy($reader))
                ->with('task:id,uuid,title,status'),
        ]);
    }

    /**
     * Whether the task should already be done, on the day it is where the reader lives.
     */
    public function isOverdueFor(User $reader): bool
    {
        return $this->status === TaskStatusEnum::Pending
            && $this->due_date !== null
            && $this->due_date->toDateString() < CarbonImmutable::now($reader->timezone)->toDateString();
    }

    /**
     * Whether the task waits for another one that is still pending.
     */
    public function isBlocked(): bool
    {
        return $this->status === TaskStatusEnum::Pending
            && $this->incomingRelationships->contains(
                fn (TaskRelationship $relationship): bool => $relationship->type === TaskRelationshipTypeEnum::Blocks
                    && $relationship->task->status === TaskStatusEnum::Pending,
            );
    }

    /**
     * Get the title under the name every other record goes by, which is what the readers of a
     * reminder ask for.
     *
     * @return Attribute<string, never>
     */
    protected function name(): Attribute
    {
        return Attribute::make(get: fn (): string => $this->title);
    }
}
