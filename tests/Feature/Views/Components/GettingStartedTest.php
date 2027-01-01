<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use App\Enums\GettingStartedStepEnum;
use App\Models\GettingStartedCompletion;
use App\Models\User;
use Dom\Element;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class GettingStartedTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_names_its_controls_and_says_how_far_the_user_is(): void
    {
        $guide = $this->guideOf($this->userWithOneStepCompleted(isMinimized: false));
        $progress = $guide->querySelector('[role="progressbar"]');

        $this->assertSame('1', $progress->getAttribute('aria-valuenow'));
        $this->assertSame('8', $progress->getAttribute('aria-valuemax'));
        $this->assertSame('1 of 8 completed', $progress->getAttribute('aria-valuetext'));
        $this->assertNotNull($guide->querySelector('button[aria-label="Minimise the guide"]'));
        $this->assertNotNull($guide->querySelector('button[aria-label="Hide the guide"]'));
        $this->assertSame('1 of 8 completed', mb_trim($guide->querySelector('[aria-live="polite"]')->textContent));
    }

    #[Test]
    public function open_steps_are_links_and_completed_ones_say_so_in_words(): void
    {
        $guide = $this->guideOf($this->userWithOneStepCompleted(isMinimized: false));

        $this->assertCount(7, $guide->querySelectorAll('li a[href]'));
        $this->assertNull($guide->querySelector('a[href="'.route('gettingStarted.steps.show', ['step' => 'first_contact']).'"]'));
        $this->assertStringContainsString('(completed)', $guide->querySelector('li')->textContent);
    }

    #[Test]
    public function minimized_it_keeps_only_its_count_and_the_way_to_unfold_it(): void
    {
        $guide = $this->guideOf($this->userWithOneStepCompleted(isMinimized: true));

        $this->assertNull($guide->querySelector('li'));
        $this->assertNotNull($guide->querySelector('button[aria-label="Expand the guide"]'));
        $this->assertStringContainsString('1 of 8 completed', $guide->textContent);
    }

    #[Test]
    public function it_offers_to_close_once_every_step_is_completed(): void
    {
        $user = User::factory()->create(['shows_getting_started_guide' => true, 'is_getting_started_guide_minimized' => false]);

        foreach (GettingStartedStepEnum::cases() as $step) {
            GettingStartedCompletion::factory()->create(['user_id' => $user->id, 'step' => $step]);
        }

        $guide = $this->guideOf($user);

        $this->assertStringContainsString('You’re all set!', $guide->textContent);
        $this->assertStringContainsString('Close the guide', $guide->textContent);
    }

    #[Test]
    public function hidden_it_leaves_an_empty_container_for_the_next_answer_to_fill(): void
    {
        $guide = $this->guideOf(User::factory()->create(['shows_getting_started_guide' => false]));

        $this->assertTrue($guide->hasAttribute('x-sync'));
        $this->assertSame('', mb_trim($guide->textContent));
    }

    private function userWithOneStepCompleted(bool $isMinimized): User
    {
        $user = User::factory()->create(['shows_getting_started_guide' => true, 'is_getting_started_guide_minimized' => $isMinimized]);
        GettingStartedCompletion::factory()->create(['user_id' => $user->id, 'step' => GettingStartedStepEnum::FirstContact]);

        return $user;
    }

    private function guideOf(User $user): Element
    {
        $html = (string) $this->actingAs($user)->blade('<x-getting-started />');

        return HTMLDocument::createFromString('<!DOCTYPE html><html><body>'.$html.'</body></html>', LIBXML_NOERROR)->getElementById('getting-started');
    }
}
