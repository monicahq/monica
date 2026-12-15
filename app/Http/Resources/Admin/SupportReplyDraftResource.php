<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources\Admin;

use App\Models\SupportReplyDraft;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/**
 * The reply administrators are preparing for a support request, before it is sent.
 *
 * @mixin SupportReplyDraft
 */
class SupportReplyDraftResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'type' => 'support_reply_draft',
            'id' => $this->uuid,
            'attributes' => [
                'body' => $this->body,
                'saved_by' => $this->author_name,
                'saved_at' => $this->updated_at->timestamp,
            ],
        ];
    }
}
