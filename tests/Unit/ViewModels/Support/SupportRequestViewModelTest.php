<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Support;

use App\Models\SupportAttachment;
use App\Models\SupportIssueLink;
use App\Models\SupportMessage;
use App\Models\SupportRequest;
use App\Models\User;
use App\ViewModels\Support\SupportRequestViewModel;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportRequestViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_the_thread_without_the_internal_notes(): void
    {
        $user = User::factory()->create();
        $supportRequest = SupportRequest::factory()->create(['account_id' => $user->account_id]);
        $question = SupportMessage::factory()->create(['support_request_id' => $supportRequest->id, 'author_name' => 'Michael Scott']);
        SupportAttachment::factory()->create(['support_message_id' => $question->id, 'original_name' => 'reminder-email.png', 'size_in_bytes' => 245760]);
        SupportMessage::factory()->note()->create(['support_request_id' => $supportRequest->id]);
        SupportMessage::factory()->reply()->create(['support_request_id' => $supportRequest->id, 'author_name' => 'Jim Halpert']);

        $messages = array_column(new SupportRequestViewModel(user: $user, supportRequest: $supportRequest)->thread(), 'message');

        $this->assertEquals(['Michael Scott', 'Jim Halpert'], array_column($messages, 'author'));
        $this->assertEquals([false, true], array_column($messages, 'isSupportTeam'));
        $this->assertEquals('reminder-email.png', $messages[0]['files'][0]['name']);
    }

    #[Test]
    public function it_counts_only_the_issues_still_linked(): void
    {
        $user = User::factory()->create();
        $supportRequest = SupportRequest::factory()->create(['account_id' => $user->account_id]);
        SupportIssueLink::factory()->unlinked()->create(['support_request_id' => $supportRequest->id]);

        $this->assertFalse(new SupportRequestViewModel(user: $user, supportRequest: $supportRequest)->hasActiveIssueLinks());

        SupportIssueLink::factory()->create(['support_request_id' => $supportRequest->id]);

        $this->assertTrue(new SupportRequestViewModel(user: $user, supportRequest: $supportRequest->refresh())->hasActiveIssueLinks());
    }

    #[Test]
    public function it_shows_where_an_untracked_request_stands(): void
    {
        $user = User::factory()->create();
        $toHandle = SupportRequest::factory()->toHandle()->create(['account_id' => $user->account_id]);
        $answered = SupportRequest::factory()->waitingOnUser()->create(['account_id' => $user->account_id]);
        $solved = SupportRequest::factory()->solved()->create(['account_id' => $user->account_id]);

        $progress = new SupportRequestViewModel(user: $user, supportRequest: $toHandle)->progress();

        $this->assertEquals(['Received', 'With our team', 'Answered', 'Solved'], $progress['steps']);
        $this->assertEquals(2, $progress['current']);
        $this->assertEquals('You will get an email', $progress['details'][2]);
        $this->assertEquals(4, new SupportRequestViewModel(user: $user, supportRequest: $answered)->progress()['current']);
        $this->assertEquals(5, new SupportRequestViewModel(user: $user, supportRequest: $solved)->progress()['current']);
    }

    #[Test]
    public function it_shows_where_a_tracked_request_stands(): void
    {
        $user = User::factory()->create();
        $open = SupportRequest::factory()->toHandle()->create(['account_id' => $user->account_id]);
        $solved = SupportRequest::factory()->solved()->create(['account_id' => $user->account_id]);
        SupportIssueLink::factory()->count(2)->create(['support_request_id' => $open->id]);
        SupportIssueLink::factory()->create(['support_request_id' => $solved->id]);

        $progress = new SupportRequestViewModel(user: $user, supportRequest: $open)->progress();

        $this->assertEquals(['Received', 'Answered', 'In progress on GitHub', 'Shipped'], $progress['steps']);
        $this->assertEquals(3, $progress['current']);
        $this->assertEquals('2 issues', $progress['details'][2]);
        $this->assertEquals(5, new SupportRequestViewModel(user: $user, supportRequest: $solved)->progress()['current']);
    }

    #[Test]
    public function it_lists_the_linked_issues_oldest_first_and_leaves_out_the_unlinked_ones(): void
    {
        $user = User::factory()->create();
        $supportRequest = SupportRequest::factory()->create(['account_id' => $user->account_id]);
        SupportIssueLink::factory()->create(['support_request_id' => $supportRequest->id, 'repository' => 'monica', 'number' => 1291, 'created_at' => now()->subDay()]);
        SupportIssueLink::factory()->unlinked()->create(['support_request_id' => $supportRequest->id, 'number' => 12]);
        SupportIssueLink::factory()->create(['support_request_id' => $supportRequest->id, 'repository' => 'erica', 'number' => 1287, 'created_at' => now()->subDays(2)]);

        $issueLinks = new SupportRequestViewModel(user: $user, supportRequest: $supportRequest)->issueLinks();

        $this->assertEquals(['monicahq/erica#1287', 'monicahq/monica#1291'], array_column($issueLinks, 'reference'));
        $this->assertEquals('https://github.com/monicahq/erica/issues/1287', $issueLinks[0]['url']);
    }

    #[Test]
    public function it_says_the_request_is_in_progress_while_it_waits_on_github(): void
    {
        $user = User::factory()->create();
        $tracked = SupportRequest::factory()->waitingOnUser()->create(['account_id' => $user->account_id]);
        $trackedAndSolved = SupportRequest::factory()->solved()->create(['account_id' => $user->account_id]);
        SupportIssueLink::factory()->create(['support_request_id' => $tracked->id]);
        SupportIssueLink::factory()->create(['support_request_id' => $trackedAndSolved->id]);

        $viewModel = new SupportRequestViewModel(user: $user, supportRequest: $tracked);

        $this->assertEquals(['In progress', 'accent', 'activity'], [$viewModel->statusLabel(), $viewModel->statusTone(), $viewModel->statusIcon()]);
        $this->assertSame('Solved', new SupportRequestViewModel(user: $user, supportRequest: $trackedAndSolved)->statusLabel());
    }

    #[Test]
    public function it_writes_one_line_in_the_thread_for_the_issues_linked_between_two_messages(): void
    {
        $user = User::factory()->create();
        $supportRequest = SupportRequest::factory()->create(['account_id' => $user->account_id]);
        $start = CarbonImmutable::parse('2026-12-03 15:00:00');
        SupportMessage::factory()->create(['support_request_id' => $supportRequest->id, 'created_at' => $start]);
        SupportIssueLink::factory()->create(['support_request_id' => $supportRequest->id, 'created_at' => $start->addMinutes(50)]);
        SupportIssueLink::factory()->unlinked()->create(['support_request_id' => $supportRequest->id, 'created_at' => $start->addMinutes(51)]);
        SupportMessage::factory()->note()->create(['support_request_id' => $supportRequest->id, 'created_at' => $start->addMinutes(52)]);
        SupportIssueLink::factory()->create(['support_request_id' => $supportRequest->id, 'created_at' => $start->addMinutes(53)]);
        SupportMessage::factory()->reply()->create(['support_request_id' => $supportRequest->id, 'created_at' => $start->addMinutes(60)]);
        SupportIssueLink::factory()->create(['support_request_id' => $supportRequest->id, 'created_at' => $start->addMinutes(70)]);

        $thread = new SupportRequestViewModel(user: $user, supportRequest: $supportRequest)->thread();

        $this->assertEquals(['message', 'issueLinkLine', 'message', 'issueLinkLine'], array_column($thread, 'kind'));
        $this->assertEquals('Linked to 3 GitHub issues', $thread[1]['label']);
        $this->assertEquals('Linked to 1 GitHub issue', $thread[3]['label']);
    }
}
