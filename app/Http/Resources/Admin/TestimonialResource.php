<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources\Admin;

use App\Models\Testimonial;
use App\Models\TestimonialEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/**
 * A testimonial as the administrators reach it: who wrote it, what happened to it, and the four
 * things the website may show. The block for the website holds nothing of the author.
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
                'reference' => $this->reference,
                'author' => $this->user === null ? null : [
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                ],
                'author_deleted_at' => $this->author_deleted_at?->timestamp,
                'display_name' => $this->display_name,
                'body' => $this->body,
                'website' => $this->website,
                'has_photo' => $this->hasPhoto(),
                'moderation_status' => $this->moderation_status->value,
                'publication_status' => $this->publication_status->value,
                'resubmitted_from' => $this->resubmitted_from?->value,
                'rejection_reason' => $this->rejection_reason,
                'version' => $this->version,
                'consent_destination' => $this->consent_destination,
                'submitted_at' => $this->submitted_at->timestamp,
                'consented_at' => $this->consented_at->timestamp,
                'consent_revoked_at' => $this->consent_revoked_at?->timestamp,
                'approved_at' => $this->approved_at?->timestamp,
                'rejected_at' => $this->rejected_at?->timestamp,
                'published_at' => $this->published_at?->timestamp,
                'withdrawn_at' => $this->withdrawn_at?->timestamp,
                'events' => $this->whenLoaded('events', fn (): array => $this->events
                    ->map(fn (TestimonialEvent $event): array => [
                        'kind' => $event->kind->value,
                        'by' => $event->actor_name,
                        'at' => $event->created_at->timestamp,
                    ])
                    ->values()
                    ->all()),
                'for_the_website' => $this->whenLoaded('events', fn (): array => $this->forTheWebsite()),
            ],
            'links' => [
                'self' => route('api.v1.admin.testimonials.show', $this->uuid),
            ],
        ];
    }
}
