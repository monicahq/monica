<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class FullAccessOfferControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_hides_the_offer_and_returns_to_the_screen_the_reader_was_on(): void
    {
        $user = User::factory()->create(['first_name' => 'Dwight']);

        $response = $this->actingAs($user)
            ->from(route('vaults.index'))
            ->put(route('fullAccessOffer.update'));

        $response->assertRedirect(route('vaults.index'));
        $this->assertInstanceOf(CarbonImmutable::class, $user->refresh()->full_access_offer_dismissed_at);
    }
}
