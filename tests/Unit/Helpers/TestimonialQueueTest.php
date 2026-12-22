<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\TestimonialQueue;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TestimonialQueueTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_puts_each_testimonial_in_exactly_one_view(): void
    {
        $pending = Testimonial::factory()->pending()->create();
        $approved = Testimonial::factory()->approved()->create();
        $published = Testimonial::factory()->published()->create();
        $rejected = Testimonial::factory()->rejected()->create();
        $removal = Testimonial::factory()->removalRequested()->create();

        $this->assertSame([$pending->id], $this->ids(TestimonialQueue::PENDING));
        $this->assertSame([$approved->id], $this->ids(TestimonialQueue::APPROVED));
        $this->assertSame([$published->id], $this->ids(TestimonialQueue::PUBLISHED));
        $this->assertSame([$rejected->id], $this->ids(TestimonialQueue::REJECTED));
        $this->assertSame([$removal->id], $this->ids(TestimonialQueue::REMOVALS));
    }

    #[Test]
    public function it_lists_the_oldest_first(): void
    {
        $newer = Testimonial::factory()->pending()->create(['submitted_at' => now()->subDay()]);
        $older = Testimonial::factory()->pending()->create(['submitted_at' => now()->subDays(3)]);

        $this->assertSame([$older->id, $newer->id], $this->ids(TestimonialQueue::PENDING));
    }

    #[Test]
    public function it_counts_what_waits_for_an_administrator(): void
    {
        Testimonial::factory()->pending()->count(2)->create();
        Testimonial::factory()->removalRequested()->create();
        Testimonial::factory()->approved()->create();
        Testimonial::factory()->published()->create();

        $this->assertSame(3, TestimonialQueue::waitingCount());
    }

    #[Test]
    public function it_falls_back_to_pending_for_a_view_it_does_not_know(): void
    {
        $this->assertSame(TestimonialQueue::PENDING, new TestimonialQueue('everything')->view);
    }

    /** @return list<int> */
    private function ids(string $view): array
    {
        return new TestimonialQueue($view)->query()->pluck('id')->all();
    }
}
