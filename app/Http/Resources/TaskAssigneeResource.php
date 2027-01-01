<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Models\TaskAssignment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/**
 * Somebody expected to do a task. The id is the one of the person, which is what the other endpoints
 * take.
 *
 * @mixin TaskAssignment
 */
class TaskAssigneeResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'type' => 'task_assignee',
            'id' => (string) $this->user_id,
            'attributes' => [
                'name' => $this->user->name,
                'assigned_at' => $this->created_at->timestamp,
            ],
        ];
    }
}
