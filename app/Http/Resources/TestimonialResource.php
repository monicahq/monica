<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/**
 * A testimonial as its author reaches it: the words, where it stands, and the reason it was
 * rejected. Nothing about the account is part of it.
 *
 * @mixin Testimonial
 */
class TestimonialResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'type' => 'testimonial',
            'id' => $this->uuid,
            'attributes' => [
                'display_name' => $this->display_name,
                'body' => $this->body,
                'website' => $this->website,
                'has_photo' => $this->hasPhoto(),
                'moderation_status' => $this->moderation_status->value,
                'publication_status' => $this->publication_status->value,
                'rejection_reason' => $this->rejection_reason,
                'version' => $this->version,
                'consent_destination' => $this->consent_destination,
                'submitted_at' => $this->submitted_at->timestamp,
                'consented_at' => $this->consented_at->timestamp,
                'approved_at' => $this->approved_at?->timestamp,
                'published_at' => $this->published_at?->timestamp,
                'withdrawn_at' => $this->withdrawn_at?->timestamp,
            ],
            'links' => [
                'self' => route('api.v1.testimonial'),
            ],
        ];
    }
}
