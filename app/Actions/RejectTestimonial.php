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
use App\Helpers\TextSanitizer;
use App\Jobs\LogAdministratorAction;
use App\Models\Testimonial;
use App\Models\TestimonialEvent;
use App\Models\User;
use App\Notifications\TestimonialRejected;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Reject a testimonial that is waiting for review, with a reason its author reads. The author can
 * edit it and send it again. The decision covers the version the administrator read.
 */
class RejectTestimonial
{
    public const int MAXIMUM_REASON_LENGTH = 1000;

    private string $cleanReason;

    public function __construct(
        private readonly User $administrator,
        private Testimonial $testimonial,
        private readonly int $version,
        private readonly string $reason,
    ) {}

    public function execute(): Testimonial
    {
        $this->sanitize();
        $this->reject();
        $this->log();
        $this->notify();

        return $this->testimonial;
    }

    private function sanitize(): void
    {
        $this->cleanReason = TextSanitizer::plainText($this->reason);
    }

    private function validate(): void
    {
        if (! $this->administrator->isAdministrator()) {
            throw new ModelNotFoundException;
        }

        if ($this->cleanReason === '' || mb_strlen($this->cleanReason) > self::MAXIMUM_REASON_LENGTH) {
            throw new TestimonialIsRefused(__('A reason is required, and it must not be longer than :maximum characters.', ['maximum' => self::MAXIMUM_REASON_LENGTH]));
        }

        if ($this->testimonial->version !== $this->version) {
            throw new TestimonialIsRefused(__('The author edited this testimonial after you opened it. Read it again before deciding.'));
        }

        if ($this->testimonial->moderation_status !== TestimonialModerationStatusEnum::Pending
            || $this->testimonial->publication_status !== TestimonialPublicationStatusEnum::Unpublished) {
            throw new TestimonialIsRefused(__('Only a testimonial waiting for review can be rejected.'));
        }
    }

    private function reject(): void
    {
        DB::transaction(function (): void {
            $this->testimonial = Testimonial::query()->lockForUpdate()->findOrFail($this->testimonial->id);
            $this->validate();

            $this->testimonial->update([
                'moderation_status' => TestimonialModerationStatusEnum::Rejected,
                'rejection_reason' => $this->cleanReason,
                'rejected_at' => now(),
            ]);

            TestimonialEvent::query()->create([
                'testimonial_id' => $this->testimonial->id,
                'kind' => TestimonialEventKindEnum::Rejected,
                'actor_name' => $this->administrator->name,
            ]);
        });
    }

    private function log(): void
    {
        LogAdministratorAction::dispatch(
            administrator: $this->administrator,
            action: AdministratorActionEnum::TestimonialRejected,
            parameters: ['reference' => $this->testimonial->reference],
            subject: $this->testimonial,
        );
    }

    private function notify(): void
    {
        $this->testimonial->user?->notify(new TestimonialRejected(
            reference: $this->testimonial->reference,
            reason: $this->cleanReason,
            url: route('settings.testimonials.index'),
        ));
    }
}
