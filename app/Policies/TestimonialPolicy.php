<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Policies;

use App\Enums\TestimonialModerationStatusEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Helpers\TestimonialAvailability;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TestimonialPolicy
{
    public function update(User $user, Testimonial $testimonial): Response
    {
        if ($testimonial->user_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        if (! TestimonialAvailability::isEnabled()) {
            return Response::deny(__('Testimonials are switched off on this instance, so this one cannot be edited. You can still withdraw it.'));
        }

        if ($testimonial->isInTheRemovalQueue()) {
            return Response::deny(__('This testimonial is waiting to be removed from the website, so it can no longer be edited.'));
        }

        return Response::allow();
    }

    public function publish(User $user, Testimonial $testimonial): Response
    {
        if ($testimonial->moderation_status !== TestimonialModerationStatusEnum::Approved) {
            return Response::deny(__('Only an approved testimonial can be marked as published.'));
        }

        if ($testimonial->publication_status !== TestimonialPublicationStatusEnum::Unpublished) {
            return Response::deny(__('This testimonial has already been published or withdrawn.'));
        }

        $olderVersionIsStillOnline = $testimonial->user_id !== null
            && Testimonial::query()
                ->where('user_id', $testimonial->user_id)
                ->where('publication_status', TestimonialPublicationStatusEnum::RemovalRequested)
                ->exists();

        if ($olderVersionIsStillOnline) {
            return Response::deny(__('The earlier version of this testimonial must be removed from the website, and its removal confirmed, before this one can be published.'));
        }

        return Response::allow();
    }
}
