<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Database\Factories;

use App\Enums\TestimonialEventKindEnum;
use App\Models\Testimonial;
use App\Models\TestimonialEvent;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/** @extends Factory<TestimonialEvent> */
class TestimonialEventFactory extends Factory
{
    protected $model = TestimonialEvent::class;

    /** @return array<string, mixed> */
    #[Override]
    public function definition(): array
    {
        return [
            'testimonial_id' => Testimonial::factory(),
            'kind' => TestimonialEventKindEnum::Submitted,
            'actor_name' => null,
        ];
    }
}
