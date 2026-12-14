<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\AdministratorActionEnum;
use App\Enums\TestimonialEventKindEnum;
use App\Enums\TestimonialModerationStatusEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Exceptions\TestimonialIsRefused;
use App\Jobs\LogAdministratorAction;
use App\Models\Testimonial;
use App\Models\TestimonialEvent;
use App\Models\User;
use App\Notifications\TestimonialApproved;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Approve a testimonial that is waiting for review. Approving does not publish it: an administrator
 * does that by hand once it is on the website. The decision covers the version the administrator
 * read, so a testimonial its author edited meanwhile is refused.
 */
class ApproveTestimonial
{
    public function __construct(
        private readonly User $administrator,
        private Testimonial $testimonial,
        private readonly int $version,
    ) {}

    public function execute(): Testimonial
    {
        $this->approve();
        $this->log();
        $this->notify();

        return $this->testimonial;
    }

    private function validate(): void
    {
        if (! $this->administrator->isAdministrator()) {
            throw new ModelNotFoundException;
        }

        if ($this->testimonial->version !== $this->version) {
            throw new TestimonialIsRefused(__('The author edited this testimonial after you opened it. Read it again before deciding.'));
        }

        if ($this->testimonial->moderation_status !== TestimonialModerationStatusEnum::Pending
            || $this->testimonial->publication_status !== TestimonialPublicationStatusEnum::Unpublished) {
            throw new TestimonialIsRefused(__('Only a testimonial waiting for review can be approved.'));
        }
    }

    private function approve(): void
    {
        DB::transaction(function (): void {
            $this->testimonial = Testimonial::query()->lockForUpdate()->findOrFail($this->testimonial->id);
            $this->validate();

            $this->testimonial->update([
                'moderation_status' => TestimonialModerationStatusEnum::Approved,
                'rejection_reason' => null,
                'approved_at' => now(),
            ]);

            TestimonialEvent::query()->create([
                'testimonial_id' => $this->testimonial->id,
                'kind' => TestimonialEventKindEnum::Approved,
                'actor_name' => $this->administrator->name,
            ]);
        });
    }

    private function log(): void
    {
        LogAdministratorAction::dispatch(
            administrator: $this->administrator,
            action: AdministratorActionEnum::TestimonialApproved,
            parameters: ['reference' => $this->testimonial->reference],
            subject: $this->testimonial,
        );
    }

    private function notify(): void
    {
        $this->testimonial->user?->notify(new TestimonialApproved(
            reference: $this->testimonial->reference,
            url: route('settings.testimonials.index'),
        ));
    }
}
