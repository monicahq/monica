<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Admin;

use App\Helpers\TestimonialQueue;
use App\Models\Testimonial;
use App\Models\User;
use App\ViewModels\Admin\TestimonialQueueViewModel;
use App\ViewModels\Admin\TestimonialReviewViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TestimonialViewModelsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_counts_only_the_views_where_something_waits(): void
    {
        Testimonial::factory()->pending()->count(2)->create();
        Testimonial::factory()->approved()->create();

        $views = collect($this->queue()->views())->keyBy('key');

        $this->assertSame(2, $views[TestimonialQueue::PENDING]['count']);
        $this->assertNull($views[TestimonialQueue::APPROVED]['count']);
        $this->assertNull($views[TestimonialQueue::REMOVALS]['count']);
        $this->assertTrue($views[TestimonialQueue::PENDING]['selected']);
    }

    #[Test]
    public function it_labels_a_pending_row_by_how_it_got_there(): void
    {
        Testimonial::factory()->pending()->create(['display_name' => 'New one']);
        Testimonial::factory()->pending()->create(['display_name' => 'Back again', 'resubmitted_from' => 'rejected', 'rejected_at' => now()->subDays(5)]);
        Testimonial::factory()->pending()->create(['display_name' => 'Changed', 'resubmitted_from' => 'approved', 'approved_at' => now()->subDays(5)]);

        $labels = collect($this->queue()->rows())->pluck('label', 'name');

        $this->assertSame('New', $labels['New one']);
        $this->assertSame('Resubmitted', $labels['Back again']);
        $this->assertSame('Edited after approval', $labels['Changed']);
    }

    #[Test]
    public function it_names_the_account_of_the_author_and_says_when_it_is_gone(): void
    {
        $pam = User::factory()->create(['first_name' => 'Pam', 'last_name' => 'Beesly', 'email' => 'pam@dundermifflin.test']);
        Testimonial::factory()->removalRequested()->create(['user_id' => $pam->id, 'display_name' => 'Pam B.']);
        Testimonial::factory()->authorDeleted()->create(['display_name' => 'Gone']);

        $rows = collect($this->queue(TestimonialQueue::REMOVALS)->rows())->keyBy('name');

        $this->assertSame('Account: Pam Beesly · pam@dundermifflin.test', $rows['Pam B.']['account']);
        $this->assertSame('Removal requested', $rows['Pam B.']['label']);
        $this->assertSame('Account: deleted', $rows['Gone']['account']);
        $this->assertSame('Account deleted', $rows['Gone']['label']);
    }

    #[Test]
    public function it_gives_the_review_screen_a_block_with_four_keys_and_no_account(): void
    {
        $pam = User::factory()->create(['email' => 'pam@dundermifflin.test']);
        $testimonial = Testimonial::factory()->approved()->create(['user_id' => $pam->id]);

        $block = json_decode(new TestimonialReviewViewModel(User::factory()->create(), $testimonial, new TestimonialQueue)->forTheWebsite(), true);

        $this->assertSame(['quote', 'name', 'website', 'avatar'], array_keys($block));
    }

    #[Test]
    public function it_lists_the_activity_newest_first(): void
    {
        $testimonial = Testimonial::factory()->approved()->create();
        $testimonial->events()->create(['kind' => 'submitted', 'actor_name' => null, 'created_at' => now()->subHour()]);
        $testimonial->events()->create(['kind' => 'approved', 'actor_name' => 'Jan Levinson', 'created_at' => now()]);

        $activity = new TestimonialReviewViewModel(User::factory()->create(), $testimonial, new TestimonialQueue)->activity();

        $this->assertSame(['Approved', 'Submitted for review'], array_column($activity, 'title'));
        $this->assertSame('By Jan Levinson.', $activity[0]['text']);
    }

    private function queue(string $view = TestimonialQueue::PENDING): TestimonialQueueViewModel
    {
        return new TestimonialQueueViewModel(administrator: User::factory()->create(), queue: new TestimonialQueue($view));
    }
}
