<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Helpers\FilterDefinition;
use App\Models\SmartList;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @mixin SmartList */
class SmartListResource extends JsonResource
{
    public function __construct(
        SmartList $resource,
        private readonly FilterDefinition $filter,
    ) {
        abort_if($filter->accessDenied, 403);

        parent::__construct($resource);
    }

    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'type' => 'smart_list',
            'id' => $this->uuid,
            'attributes' => [
                'name' => $this->name,
                'description' => $this->description,
                'icon' => $this->icon,
                'colour' => $this->colour->value,
                'position' => $this->position,
                'template_ids' => $this->template_ids,
                'definition' => $this->definition,
                'sort' => $this->sort?->value,
                'direction' => $this->direction?->value,
                'hidden_column_ids' => $this->hidden_column_ids ?? [],
                'issues' => $this->filter->issues(),
                'created_at' => $this->created_at->timestamp,
                'updated_at' => $this->updated_at?->timestamp,
            ],
            'links' => [
                'self' => route('api.v1.smartLists.show', [$this->vault, $this->uuid]),
                'web' => route('smartLists.show', [$this->vault, $this->resource]),
            ],
        ];
    }
}
