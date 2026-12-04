<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Models\StructureVersionSection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @mixin StructureVersionSection */
class StructureVersionSectionResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $sectionVersion = $this->sectionVersion;

        return [
            'type' => 'structure_version_section',
            'id' => (string) $this->id,
            'attributes' => [
                'position' => $this->position,
                'title' => $this->title_override ?? $sectionVersion->section->name,
                'title_override' => $this->title_override,
                'section_id' => $sectionVersion->section->uuid,
                'section_name' => $sectionVersion->section->name,
                'section_version_number' => $sectionVersion->version_number,
                'section_version_status' => $sectionVersion->status->value,
                'is_collapsed_by_default' => $this->is_collapsed_by_default,
                'fields' => FieldResource::collection($sectionVersion->fields)->resolve(),
            ],
        ];
    }
}
