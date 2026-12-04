<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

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
                'conflicts' => $preview['conflicts'],
                'moves' => $preview['moves'],
                'collisions' => $preview['collisions'],
                'set_aside' => $preview['set_aside'],
                'folds' => $preview['folds'],
                'fingerprint' => $preview['fingerprint'],
            ],
        ];
    }
}
