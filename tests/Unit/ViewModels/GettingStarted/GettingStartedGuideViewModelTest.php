<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\GettingStarted;

use App\Enums\GettingStartedStepEnum;
use App\Models\GettingStartedCompletion;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\GettingStarted\GettingStartedGuideViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class GettingStartedGuideViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_steps_of_both_sections_and_counts_the_completed_ones(): void
    {
        $user = User::factory()->create();
        GettingStartedCompletion::factory()->create(['user_id' => $user->id, 'step' => GettingStartedStepEnum::FirstRelationship]);
        GettingStartedCompletion::factory()->create(['user_id' => $user->id, 'step' => GettingStartedStepEnum::CustomContactTemplate]);

        $viewModel = new GettingStartedGuideViewModel(user: $user);
        [$discover, $personalize] = $viewModel->sections();

        $this->assertSame(['Discover Monica', 'Make Monica yours'], [$discover['title'], $personalize['title']]);
        $this->assertSame([false, true, false, false, false, false], array_column($discover['steps'], 'isCompleted'));
        $this->assertSame([false, true], array_column($personalize['steps'], 'isCompleted'));
        $this->assertSame('2 of 8 completed', $viewModel->progressLabel());
        $this->assertSame(25, $viewModel->percent());
        $this->assertFalse($viewModel->isCompleted());
    }

    #[Test]
    public function it_is_completed_once_every_step_is(): void
    {
        $user = User::factory()->create();

        foreach (GettingStartedStepEnum::cases() as $step) {
            GettingStartedCompletion::factory()->create(['user_id' => $user->id, 'step' => $step]);
        }

        $this->assertTrue(new GettingStartedGuideViewModel(user: $user)->isCompleted());
    }

    #[Test]
    public function its_links_lead_to_the_vault_being_looked_at_when_there_is_one(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->assertSame(
            route('gettingStarted.steps.show', ['step' => 'first_contact', 'vault' => $vault]),
            new GettingStartedGuideViewModel(user: $user, vault: $vault)->sections()[0]['steps'][0]['url'],
        );
        $this->assertSame(
            route('gettingStarted.steps.show', ['step' => 'first_contact']),
            new GettingStartedGuideViewModel(user: $user)->sections()[0]['steps'][0]['url'],
        );
    }

    #[Test]
    public function how_it_is_displayed_is_left_to_the_width_of_the_screen_until_the_user_chooses(): void
    {
        $display = fn (?bool $isMinimized): string => new GettingStartedGuideViewModel(
            user: User::factory()->make(['is_getting_started_guide_minimized' => $isMinimized]),
        )->display();

        $this->assertSame(['unset', 'minimized', 'expanded'], [$display(null), $display(true), $display(false)]);
    }
}
