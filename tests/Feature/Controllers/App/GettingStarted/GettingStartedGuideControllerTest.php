<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\GettingStarted;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class GettingStartedGuideControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_minimizes_the_guide_and_stays_on_the_screen(): void
    {
        $user = User::factory()->create(['shows_getting_started_guide' => true]);

        $this->actingAs($user)
            ->from(route('settings.preferences.index'))
            ->put(route('gettingStarted.update'), ['is_minimized' => '1'])
            ->assertRedirect(route('settings.preferences.index'));

        $this->assertTrue($user->refresh()->is_getting_started_guide_minimized);
    }

    #[Test]
    public function it_refuses_a_request_without_a_value(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('gettingStarted.update'))->assertSessionHasErrors('is_minimized');

        $this->assertNull($user->refresh()->is_getting_started_guide_minimized);
    }

    #[Test]
    public function it_hides_the_guide_and_says_where_to_find_it_again(): void
    {
        Queue::fake();

        $user = User::factory()->create(['shows_getting_started_guide' => true]);

        $this->actingAs($user)
            ->from(route('vaults.index'))
            ->delete(route('gettingStarted.destroy'))
            ->assertRedirect(route('vaults.index'))
            ->assertSessionHas('status', 'The getting started guide is hidden.')
            ->assertSessionHas('status_description', 'You can show it again from Preferences, in your settings.');

        $this->assertFalse($user->refresh()->shows_getting_started_guide);
    }
}
