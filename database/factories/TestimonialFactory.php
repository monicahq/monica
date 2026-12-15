<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Enums\TestimonialModerationStatusEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<Testimonial> */
class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'display_name' => fake()->name(),
            'body' => fake()->sentence(12),
            'website' => null,
            'moderation_status' => TestimonialModerationStatusEnum::Pending,
            'publication_status' => TestimonialPublicationStatusEnum::Unpublished,
            'version' => 1,
            'consent_destination' => Testimonial::DESTINATION,
            'submitted_at' => now(),
            'consented_at' => now(),
        ];
    }

    public function pending(): static
    {
        return $this->state([
            'moderation_status' => TestimonialModerationStatusEnum::Pending,
            'publication_status' => TestimonialPublicationStatusEnum::Unpublished,
        ]);
    }

    public function approved(): static
    {
        return $this->state([
            'moderation_status' => TestimonialModerationStatusEnum::Approved,
            'publication_status' => TestimonialPublicationStatusEnum::Unpublished,
            'approved_at' => now(),
        ]);
    }

    public function rejected(string $reason = 'Please say more about how you use it.'): static
    {
        return $this->state([
            'moderation_status' => TestimonialModerationStatusEnum::Rejected,
            'publication_status' => TestimonialPublicationStatusEnum::Unpublished,
            'rejection_reason' => $reason,
            'rejected_at' => now(),
        ]);
    }

    public function published(): static
    {
        return $this->state([
            'moderation_status' => TestimonialModerationStatusEnum::Approved,
            'publication_status' => TestimonialPublicationStatusEnum::Published,
            'approved_at' => now(),
            'published_at' => now(),
        ]);
    }

    public function removalRequested(): static
    {
        return $this->state([
            'moderation_status' => TestimonialModerationStatusEnum::Approved,
            'publication_status' => TestimonialPublicationStatusEnum::RemovalRequested,
            'approved_at' => now()->subDay(),
            'published_at' => now()->subDay(),
            'consent_revoked_at' => now(),
            'withdrawn_at' => now(),
        ]);
    }

    public function authorDeleted(): static
    {
        return $this->removalRequested()->state([
            'user_id' => null,
            'author_deleted_at' => now(),
        ]);
    }
}
