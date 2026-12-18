<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Models\File;
use App\Models\Possession;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @mixin File */
class PossessionPhotoResource extends JsonResource
{
    public function __construct(
        File $resource,
        private readonly Possession $possession,
        private readonly bool $isMain,
    ) {
        parent::__construct($resource);
    }

    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $address = [$this->possession->vault, $this->possession, $this->uuid];

        return [
            'type' => 'possession_photo',
            'id' => $this->uuid,
            'attributes' => [
                'is_main' => $this->isMain,
                'width' => $this->width,
                'height' => $this->height,
                'size_in_bytes' => $this->size_in_bytes,
                'mime_type' => $this->mime_type,
                'created_at' => $this->created_at->timestamp,
            ],
            'links' => [
                'content' => route('api.v1.possessions.photos.content.show', $address),
                'preview' => route('api.v1.possessions.photos.preview.show', $address),
            ],
        ];
    }
}
