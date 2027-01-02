<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Settings\Account\Preferences;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class GettingStartedControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_the_guide(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $this->actingAs($user)->put(route('settings.gettingStarted.update'), ['shows_getting_started_guide' => '1'])
            ->assertRedirect(route('settings.preferences.index'))
            ->assertSessionHas('status', 'The getting started guide is shown.');

        $this->assertTrue($user->refresh()->shows_getting_started_guide);
    }

    #[Test]
    public function it_refuses_a_request_without_a_value(): void
    {
        $user = User::factory()->create(['shows_getting_started_guide' => true]);

        $this->actingAs($user)->put(route('settings.gettingStarted.update'))->assertSessionHasErrors('shows_getting_started_guide');

        $this->assertTrue($user->refresh()->shows_getting_started_guide);
    }
}
