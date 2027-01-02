<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Enums\GettingStartedStepEnum;
use App\Models\GettingStartedCompletion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MeGettingStartedControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_hides_the_guide_and_keeps_what_is_left_out(): void
    {
        Queue::fake();

        $user = User::factory()->create(['shows_getting_started_guide' => true, 'is_getting_started_guide_minimized' => true]);
        Sanctum::actingAs($user);

        $this->json('PUT', '/api/v1/me/getting-started', ['shows_getting_started_guide' => false])
            ->assertOk()
            ->assertJsonPath('data.attributes.shows_getting_started_guide', false)
            ->assertJsonPath('data.attributes.is_getting_started_guide_minimized', true);
    }

    #[Test]
    public function it_minimizes_the_guide_and_gives_the_completed_steps(): void
    {
        $user = User::factory()->create(['shows_getting_started_guide' => true]);
        GettingStartedCompletion::factory()->create([
            'user_id' => $user->id,
            'step' => GettingStartedStepEnum::FirstContact,
            'completed_at' => '2027-01-01 18:40:00',
        ]);
        Sanctum::actingAs($user);

        $this->json('PUT', '/api/v1/me/getting-started', ['is_getting_started_guide_minimized' => true])
            ->assertOk()
            ->assertJsonPath('data.attributes.shows_getting_started_guide', true)
            ->assertJsonPath('data.attributes.is_getting_started_guide_minimized', true)
            ->assertJsonPath('data.attributes.getting_started_steps.first_contact', 1798828800)
            ->assertJsonPath('data.attributes.getting_started_steps.first_relationship', null)
            ->assertJsonCount(8, 'data.attributes.getting_started_steps');
    }

    #[Test]
    public function it_refuses_a_value_that_is_neither_true_nor_false(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('PUT', '/api/v1/me/getting-started', [
            'shows_getting_started_guide' => 'later',
            'is_getting_started_guide_minimized' => null,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['shows_getting_started_guide', 'is_getting_started_guide_minimized']);
    }
}
