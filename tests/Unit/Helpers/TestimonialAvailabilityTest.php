<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\TestimonialAvailability;
use App\Models\Administrator;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TestimonialAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_offers_testimonials_once_somebody_administers_the_instance(): void
    {
        $this->assertFalse(TestimonialAvailability::isOffered());

        Administrator::factory()->create(['user_id' => User::factory()->create()->id]);

        $this->assertTrue(TestimonialAvailability::isOffered());
    }

    #[Test]
    public function it_offers_nothing_while_testimonials_are_switched_off(): void
    {
        Administrator::factory()->create(['user_id' => User::factory()->create()->id]);

        config(['monica.testimonials_enabled' => false]);

        $this->assertFalse(TestimonialAvailability::isEnabled());
        $this->assertFalse(TestimonialAvailability::isOffered());
    }

    #[Test]
    public function it_leaves_a_deactivated_administrator_out(): void
    {
        $active = User::factory()->create(['first_name' => 'Michael']);
        $deactivated = User::factory()->create(['first_name' => 'Dwight', 'is_active' => false]);
        Administrator::factory()->create(['user_id' => $active->id]);
        Administrator::factory()->create(['user_id' => $deactivated->id]);

        $this->assertSame([$active->id], TestimonialAvailability::administrators()->pluck('id')->all());
    }
}
