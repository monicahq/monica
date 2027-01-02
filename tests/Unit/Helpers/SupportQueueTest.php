<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\SupportQueue;
use App\Models\SupportIssueLink;
use App\Models\SupportMessage;
use App\Models\SupportReplyDraft;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportQueueTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_starts_on_the_requests_to_handle_newest_first(): void
    {
        SupportRequest::factory()->toHandle()->create(['subject' => 'Reminders not received', 'created_at' => now()->subHours(3)]);
        SupportRequest::factory()->toHandle()->create(['subject' => 'vCard import stops at 50', 'created_at' => now()->subDays(8)]);
        SupportRequest::factory()->waitingOnUser()->create(['subject' => 'Sort people by last contacted']);

        $queue = new SupportQueue(view: 'Scranton');

        $this->assertEquals(['Reminders not received', 'vCard import stops at 50'], $queue->query()->pluck('subject')->all());
        $this->assertEquals(['to_handle' => 2, 'waiting_on_user' => 1, 'solved' => 0, 'all' => 3], $queue->counts());
    }

    #[Test]
    public function it_lists_every_view_by_opening_date_newest_first(): void
    {
        SupportRequest::factory()->waitingOnUser()->create(['subject' => 'Sort people by last contacted', 'created_at' => now()->subDays(2), 'last_activity_at' => now()->subDays(2)]);
        SupportRequest::factory()->waitingOnUser()->create(['subject' => 'Dundie award reminders', 'created_at' => now()->subDays(9), 'last_activity_at' => now()]);
        SupportRequest::factory()->solved()->create(['subject' => 'October invoice', 'created_at' => now()->subDays(5)]);
        SupportRequest::factory()->solved()->create(['subject' => 'Pretzel day calendar', 'created_at' => now()->subHour()]);

        $subjects = fn (string $view): array => new SupportQueue(view: $view)->query()->pluck('subject')->all();

        $this->assertEquals(['Sort people by last contacted', 'Dundie award reminders'], $subjects('waiting_on_user'));
        $this->assertEquals(['Pretzel day calendar', 'October invoice'], $subjects('solved'));
        $this->assertEquals(['Pretzel day calendar', 'Sort people by last contacted', 'October invoice', 'Dundie award reminders'], $subjects('all'));
    }

    #[Test]
    public function it_lists_requests_opened_at_the_same_moment_last_recorded_first_across_pages(): void
    {
        $requests = SupportRequest::factory()->count(3)->toHandle()->create(['created_at' => now()->subDay()]);

        $queue = new SupportQueue;

        $this->assertEquals([$requests[2]->id, $requests[1]->id], $queue->query()->paginate(perPage: 2, page: 1)->pluck('id')->all());
        $this->assertEquals([$requests[0]->id], $queue->query()->paginate(perPage: 2, page: 2)->pluck('id')->all());
    }

    #[Test]
    public function it_filters_by_text_category_user_and_age(): void
    {
        $jonas = User::factory()->create(['first_name' => 'Jonas', 'last_name' => 'Weber']);
        $import = SupportRequest::factory()->create(['user_id' => $jonas->id, 'category' => 'technical', 'subject' => 'vCard import stops at 50', 'created_at' => now()->subDays(8)]);
        SupportMessage::factory()->create(['support_request_id' => $import->id, 'body' => 'It has a photo embedded as base64.']);
        SupportRequest::factory()->create(['category' => 'billing', 'subject' => 'October invoice', 'number' => 247020, 'created_at' => now()->subHours(19)]);

        $subjects = fn (SupportQueue $queue): array => $queue->query()->pluck('subject')->all();

        $this->assertEquals(['vCard import stops at 50'], $subjects(new SupportQueue(view: 'all', search: 'base64')));
        $this->assertEquals(['vCard import stops at 50'], $subjects(new SupportQueue(view: 'all', search: 'weber')));
        $this->assertEquals(['October invoice'], $subjects(new SupportQueue(view: 'all', search: 'MON-247020')));
        $this->assertEquals(['October invoice'], $subjects(new SupportQueue(view: 'all', category: 'billing')));
        $this->assertEquals(['vCard import stops at 50'], $subjects(new SupportQueue(view: 'all', user: (string) $jonas->id)));
        $this->assertEquals(['October invoice'], $subjects(new SupportQueue(view: 'all', age: 'day')));
        $this->assertEquals(['vCard import stops at 50'], $subjects(new SupportQueue(view: 'all', age: 'old')));
    }

    #[Test]
    public function it_ignores_a_filter_it_does_not_know(): void
    {
        $queue = new SupportQueue(category: 'paper', user: 'Dwight', age: 'forever', linked: 'maybe');

        $this->assertFalse($queue->hasFilters());
        $this->assertEquals(['view' => 'to_handle'], $queue->parameters());
    }

    #[Test]
    public function it_tells_which_requests_hold_a_draft_reply(): void
    {
        $drafted = SupportRequest::factory()->toHandle()->create(['subject' => 'Reminders not received', 'created_at' => now()->subDay()]);
        SupportRequest::factory()->toHandle()->create(['subject' => 'vCard import stops at 50']);
        SupportReplyDraft::factory()->create(['support_request_id' => $drafted->id]);

        $this->assertEquals([false, true], new SupportQueue()->query()->pluck('reply_draft_exists')->map(fn (mixed $exists): bool => (bool) $exists)->all());
    }

    #[Test]
    public function it_filters_by_whether_a_request_waits_on_a_github_issue(): void
    {
        $birthdays = SupportRequest::factory()->toHandle()->create(['subject' => 'Dundie award reminders']);
        SupportIssueLink::factory()->create(['support_request_id' => $birthdays->id]);
        $deceased = SupportRequest::factory()->toHandle()->create(['subject' => 'Pretzel day calendar']);
        SupportIssueLink::factory()->unlinked()->create(['support_request_id' => $deceased->id]);
        SupportRequest::factory()->solved()->create(['subject' => 'Scranton branch import']);

        $linked = new SupportQueue(linked: 'yes');
        $notLinked = new SupportQueue(linked: 'no');

        $this->assertEquals(['Dundie award reminders'], $linked->query()->pluck('subject')->all());
        $this->assertEquals(['to_handle' => 1, 'waiting_on_user' => 0, 'solved' => 0, 'all' => 1], $linked->counts());
        $this->assertEquals(['Pretzel day calendar'], $notLinked->query()->pluck('subject')->all());
        $this->assertEquals(['to_handle' => 1, 'waiting_on_user' => 0, 'solved' => 1, 'all' => 2], $notLinked->counts());
        $this->assertTrue($linked->hasFilters());
        $this->assertEquals(['view' => 'to_handle', 'linked' => 'yes'], $linked->parameters());
    }
}
