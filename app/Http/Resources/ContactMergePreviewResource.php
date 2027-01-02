<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

class ContactMergePreviewResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        /** @var array<string, mixed> $preview */
        $preview = $this->resource;

        return [
            'type' => 'contact_merge_preview',
            'attributes' => [
                'kept' => $preview['kept'],
                'other' => $preview['other'],
                'conflicts' => $this->conflicts($request, $preview['conflicts']),
                'moves' => $preview['moves'],
                'collisions' => $preview['collisions'],
                'set_aside' => $preview['set_aside'],
                'folds' => $preview['folds'],
                'fingerprint' => $preview['fingerprint'],
            ],
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $conflicts
     * @return list<array<string, mixed>>
     */
    private function conflicts(Request $request, array $conflicts): array
    {
        if ($request->user()->reachesSensitiveFields()) {
            return $conflicts;
        }

        $readable = Field::query()
            ->whereKey(array_filter(array_column($conflicts, 'field_id')))
            ->withoutSensitiveValues()
            ->pluck('id')
            ->all();

        return array_map(
            fn (array $conflict): array => $conflict['field_id'] === null || in_array($conflict['field_id'], $readable, true)
                ? $conflict
                : [...$conflict, 'kept_value' => null, 'other_value' => null],
            $conflicts,
        );
    }
}
