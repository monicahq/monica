<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Helpers\VaultPeople;
use App\Models\Task;
use App\Models\TaskLink;
use App\Models\TaskRelationship;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/**
 * A task with everything attached to it, read by whoever makes the request. Load it with
 * {@see Task::scopeWithDetails()}, which leaves out what they cannot see.
 *
 * @mixin Task
 */
class TaskResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $reader = $request->user();

        return [
            'type' => 'task',
            'id' => $this->uuid,
            'attributes' => [
                'title' => $this->title,
                'description' => $this->description,
                'status' => $this->status->value,
                'due_date' => $this->due_date?->toDateString(),
                'is_overdue' => $this->isOverdueFor($reader),
                'is_blocked' => $this->isBlocked(),
                'assignees' => $this->assignees->map($this->person(...))->filter()->values()->all(),
                'links' => $this->links
                    ->filter(fn (TaskLink $link): bool => $link->isShownTo($reader->account))
                    ->map(fn (TaskLink $link): array => [
                        'id' => $link->uuid,
                        ...new TaskLinkResource($link)->concerns(),
                    ])
                    ->values()
                    ->all(),
                'relationships' => $this->outgoingRelationships
                    ->concat($this->incomingRelationships)
                    ->sortBy('id')
                    ->map(fn (TaskRelationship $relationship): array => [
                        'id' => $relationship->uuid,
                        ...new TaskRelationshipResource($relationship, $this->resource)->seenFromTheTask(),
                    ])
                    ->values()
                    ->all(),
                'generated_from' => $this->generation === null ? null : [
                    'reminder' => [
                        'id' => $this->generation->reminder->uuid,
                        'name' => $this->generation->reminder->name,
                    ],
                    'date' => $this->generation->local_date->toDateString(),
                ],
                'created_by' => $this->person($this->createdBy),
                'completed_by' => $this->person($this->completedBy),
                'cancelled_by' => $this->person($this->cancelledBy),
                'completed_at' => $this->completed_at?->timestamp,
                'cancelled_at' => $this->cancelled_at?->timestamp,
                'created_at' => $this->created_at->timestamp,
                'updated_at' => $this->updated_at?->timestamp,
            ],
            'links' => [
                'self' => route('api.v1.tasks.show', [$this->vault, $this->resource]),
            ],
        ];
    }

    /** @return array{id: string, name: string}|null */
    private function person(?User $person): ?array
    {
        if ($person === null || ! app(VaultPeople::class)->includes($this->vault, $person)) {
            return null;
        }

        return ['id' => (string) $person->id, 'name' => $person->name];
    }
}
