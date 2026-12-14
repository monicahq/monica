<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\TestimonialEventKindEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\TestimonialIsRefused;
use App\Helpers\TestimonialAvailability;
use App\Jobs\LogUserAction;
use App\Models\Testimonial;
use App\Models\TestimonialEvent;
use App\Models\User;
use App\Notifications\TestimonialRemovalRequested;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/**
 * Take a testimonial back. One that never reached the website is deleted at once, photo included.
 * A published one has its agreement revoked and waits in the queue of the administrators until it
 * is off the website, and can no longer be approved or published. It works while testimonials are
 * switched off: nobody is kept from taking their words back.
 */
class WithdrawTestimonial
{
    private bool $wasPublished;

    public function __construct(
        private readonly User $user,
        private Testimonial $testimonial,
    ) {}

    public function execute(): void
    {
        DB::transaction(function (): void {
            $this->testimonial = Testimonial::query()->lockForUpdate()->findOrFail($this->testimonial->id);
            $this->validate();
            $this->wasPublished = $this->testimonial->isPublished();

            if ($this->wasPublished) {
                $this->queueForRemoval();
            } else {
                $this->testimonial->delete();
            }
        });

        if ($this->wasPublished) {
            $this->notify();
        } else {
            $this->testimonial->removePhoto();
        }

        $this->log();
    }

    private function validate(): void
    {
        if ($this->testimonial->user_id !== $this->user->id) {
            throw new ModelNotFoundException;
        }

        if ($this->testimonial->isInTheRemovalQueue()) {
            throw new TestimonialIsRefused(__('This testimonial is already waiting to be removed from the website.'));
        }
    }

    private function queueForRemoval(): void
    {
        $this->testimonial->update([
            'publication_status' => TestimonialPublicationStatusEnum::RemovalRequested,
            'consent_revoked_at' => now(),
            'withdrawn_at' => now(),
        ]);

        TestimonialEvent::query()->create([
            'testimonial_id' => $this->testimonial->id,
            'kind' => TestimonialEventKindEnum::Withdrawn,
            'actor_name' => null,
        ]);
    }

    private function notify(): void
    {
        Notification::send(
            TestimonialAvailability::administrators()->reject(fn (User $administrator): bool => $administrator->id === $this->user->id),
            new TestimonialRemovalRequested(
                reference: $this->testimonial->reference,
                displayName: $this->testimonial->display_name,
                accountDeleted: false,
                url: route('admin.testimonials.index', ['view' => 'removals']),
            ),
        );
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::TestimonialWithdrawn,
            parameters: ['published' => $this->wasPublished],
            loggable: $this->wasPublished ? $this->testimonial : null,
        );
    }
}
