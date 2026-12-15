<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Models\SupportIssueLink;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/**
 * @mixin SupportIssueLink
 */
class SupportIssueLinkResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'type' => 'support_issue_link',
            'id' => $this->uuid,
            'attributes' => [
                'reference' => $this->reference,
                'url' => $this->url,
                'linked_at' => $this->created_at->timestamp,
            ],
        ];
    }
}
