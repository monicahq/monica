<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Models\Task;
use App\Models\TaskRelationship;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/**
 * What links a task to another one, read from the first of them: the same row says `blocks` from one
 * side and `blocked_by` from the other.
 *
 * @mixin TaskRelationship
 */
class TaskRelationshipResource extends JsonResource
{
    public function __construct(TaskRelationship $relationship, private readonly Task $seenFrom)
    {
        parent::__construct($relationship);
    }

    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'type' => 'task_relationship',
            'id' => $this->uuid,
            'attributes' => [
                ...$this->seenFromTheTask(),
                'created_at' => $this->created_at->timestamp,
            ],
        ];
    }

    /** @return array{type: string, task: array{id: string, title: string, status: string}} */
    public function seenFromTheTask(): array
    {
        $isFirst = $this->task_id === $this->seenFrom->id;
        $other = $isFirst ? $this->relatedTask : $this->task;

        return [
            'type' => ($isFirst ? $this->type : $this->type->seenFromTheOtherSide())->value,
            'task' => ['id' => $other->uuid, 'title' => $other->title, 'status' => $other->status->value],
        ];
    }
}
