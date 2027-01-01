<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Models\KnowledgeList;
use App\Models\KnowledgeNote;
use App\Models\TaskLink;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @mixin TaskLink */
class TaskLinkResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'type' => 'task_link',
            'id' => $this->uuid,
            'attributes' => [
                ...$this->concerns(),
                'created_at' => $this->created_at->timestamp,
            ],
        ];
    }

    /** @return array{type: string|null, record: array{id: string, name: string}} */
    public function concerns(): array
    {
        $record = $this->linkable;

        return [
            'type' => $this->kind()?->value,
            'record' => [
                'id' => $record->uuid,
                'name' => $record instanceof KnowledgeNote || $record instanceof KnowledgeList ? $record->title : $record->name,
            ],
        ];
    }
}
