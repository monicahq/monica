<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\AdministratorActionEnum;
use App\Enums\TestimonialEventKindEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Jobs\LogAdministratorAction;
use App\Models\Testimonial;
use App\Models\TestimonialEvent;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Record that an approved testimonial is now on the website. Publishing is done by hand for now, so
 * this only tells the author and the other administrators where it stands.
 */
class PublishTestimonial
{
    public function __construct(
        private readonly User $administrator,
        private readonly Testimonial $testimonial,
    ) {}

    public function execute(): Testimonial
    {
        $this->validate();
        $this->publish();
        $this->log();

        return $this->testimonial;
    }

    private function validate(): void
    {
        if (! $this->administrator->isAdministrator()) {
            throw new ModelNotFoundException;
        }

        $this->administrator->authorize('publish', $this->testimonial);
    }

    private function publish(): void
    {
        DB::transaction(function (): void {
            $this->testimonial->update([
                'publication_status' => TestimonialPublicationStatusEnum::Published,
                'published_at' => now(),
            ]);

            TestimonialEvent::query()->create([
                'testimonial_id' => $this->testimonial->id,
                'kind' => TestimonialEventKindEnum::Published,
                'actor_name' => $this->administrator->name,
            ]);
        });
    }

    private function log(): void
    {
        LogAdministratorAction::dispatch(
            administrator: $this->administrator,
            action: AdministratorActionEnum::TestimonialPublished,
            parameters: ['reference' => $this->testimonial->reference],
            subject: $this->testimonial,
        );
    }
}
