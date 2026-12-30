<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\SupportAvailability;
use App\Models\Administrator;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_offers_support_once_somebody_administers_the_instance(): void
    {
        $this->assertFalse(SupportAvailability::isOffered());

        Administrator::factory()->create(['user_id' => User::factory()->create()->id]);

        $this->assertTrue(SupportAvailability::isOffered());
    }

    #[Test]
    public function it_stops_offering_support_once_the_last_administrator_is_deactivated(): void
    {
        $michael = User::factory()->create();
        Administrator::factory()->create(['user_id' => $michael->id]);

        $this->assertTrue(SupportAvailability::isOffered());

        $michael->update(['is_active' => false]);

        $this->assertFalse(SupportAvailability::isOffered());
    }

    #[Test]
    public function it_offers_nothing_while_support_is_switched_off(): void
    {
        Administrator::factory()->create(['user_id' => User::factory()->create()->id]);

        config(['monica.support_enabled' => false]);

        $this->assertFalse(SupportAvailability::isEnabled());
        $this->assertFalse(SupportAvailability::isOffered());
    }
}
