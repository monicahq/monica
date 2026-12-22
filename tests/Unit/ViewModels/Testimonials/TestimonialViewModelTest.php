<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Testimonials;

use App\Models\Testimonial;
use App\Models\User;
use App\ViewModels\Testimonials\TestimonialViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TestimonialViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_nothing_to_somebody_who_has_none_while_the_feature_is_off(): void
    {
        config(['monica.testimonials_enabled' => false]);

        $viewModel = new TestimonialViewModel(user: User::factory()->create());

        $this->assertFalse($viewModel->isVisible());
    }

    #[Test]
    public function it_keeps_showing_a_testimonial_that_exists_while_the_feature_is_off(): void
    {
        config(['monica.testimonials_enabled' => false]);
        $pam = User::factory()->create();
        Testimonial::factory()->pending()->create(['user_id' => $pam->id]);

        $this->assertTrue(new TestimonialViewModel(user: $pam)->isVisible());
    }

    #[Test]
    public function it_prefills_the_display_name_with_the_account_name(): void
    {
        $pam = User::factory()->create(['first_name' => 'Pam', 'last_name' => 'Beesly']);

        $this->assertSame('Pam Beesly', new TestimonialViewModel(user: $pam)->form()['display_name']);
    }

    #[Test]
    public function it_gives_the_rejection_reason_to_the_author(): void
    {
        $pam = User::factory()->create();
        Testimonial::factory()->rejected('Say more about reminders.')->create(['user_id' => $pam->id]);

        $standing = new TestimonialViewModel(user: $pam)->standing();

        $this->assertSame('Not approved', $standing['title']);
        $this->assertStringContainsString('Say more about reminders.', $standing['text']);
    }

    #[Test]
    public function it_marks_the_review_step_as_current_while_pending(): void
    {
        $pam = User::factory()->create();
        Testimonial::factory()->pending()->create(['user_id' => $pam->id]);

        $steps = new TestimonialViewModel(user: $pam)->steps();

        $this->assertSame(['done', 'current', 'todo', 'todo'], array_column($steps, 'state'));
    }

    #[Test]
    public function it_marks_every_step_done_once_published(): void
    {
        $pam = User::factory()->create();
        Testimonial::factory()->published()->create(['user_id' => $pam->id]);

        $steps = new TestimonialViewModel(user: $pam)->steps();

        $this->assertSame(['done', 'done', 'done', 'done'], array_column($steps, 'state'));
    }

    #[Test]
    public function it_marks_publication_as_the_current_step_once_approved(): void
    {
        $pam = User::factory()->create();
        Testimonial::factory()->approved()->create(['user_id' => $pam->id]);

        $steps = new TestimonialViewModel(user: $pam)->steps();

        $this->assertSame(['done', 'done', 'done', 'current'], array_column($steps, 'state'));
    }
}
