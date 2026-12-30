<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Admin;

use App\Helpers\SupportQueue;
use App\Models\SupportIssueLink;
use App\Models\SupportMessage;
use App\Models\SupportReplyDraft;
use App\Models\SupportRequest;
use App\Models\SupportStatusChange;
use App\Models\User;
use App\ViewModels\Admin\SupportRequestViewModel;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportRequestViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_the_administrators_the_notes_of_the_request(): void
    {
        $supportRequest = SupportRequest::factory()->create();
        SupportMessage::factory()->create(['support_request_id' => $supportRequest->id]);
        SupportMessage::factory()->note()->create(['support_request_id' => $supportRequest->id, 'body' => 'Check the domain reputation first.']);

        $this->assertEquals(['message', 'note'], array_column($this->viewModel($supportRequest)->thread(), 'kind'));
    }

    #[Test]
    public function it_gives_the_draft_reply_with_who_saved_it_last(): void
    {
        $supportRequest = SupportRequest::factory()->create();
        SupportReplyDraft::factory()->create([
            'support_request_id' => $supportRequest->id,
            'author_name' => 'Michael Scott',
            'body' => 'Your reminders leave at the right hour now.',
            'updated_at' => '2026-12-05 08:30:00',
        ]);

        $draft = $this->viewModel($supportRequest)->draft();

        $this->assertEquals('Your reminders leave at the right hour now.', $draft['body']);
        $this->assertEquals('Michael Scott', $draft['author']);
        $this->assertStringContainsString('2026', $draft['when']);
        $this->assertEquals(CarbonImmutable::parse('2026-12-05 08:30:00')->toIso8601String(), $draft['savedAt']);
    }

    #[Test]
    public function it_gives_no_draft_when_nobody_saved_one(): void
    {
        $this->assertNull($this->viewModel(SupportRequest::factory()->create())->draft());
    }

    #[Test]
    public function it_lists_the_issues_it_waits_on_oldest_first(): void
    {
        $supportRequest = SupportRequest::factory()->create();
        SupportIssueLink::factory()->create(['support_request_id' => $supportRequest->id, 'owner' => 'monicahq', 'repository' => 'monica', 'number' => 8070, 'created_at' => now()->subHour()]);
        SupportIssueLink::factory()->unlinked()->create(['support_request_id' => $supportRequest->id, 'number' => 12]);
        $latest = SupportIssueLink::factory()->create(['support_request_id' => $supportRequest->id, 'owner' => 'monicahq', 'repository' => 'erica', 'number' => 1287]);

        $issueLinks = $this->viewModel($supportRequest)->issueLinks();

        $this->assertEquals(['monicahq/monica#8070', 'monicahq/erica#1287'], array_column($issueLinks, 'reference'));
        $this->assertEquals('https://github.com/monicahq/erica/issues/1287', $issueLinks[1]['url']);
        $this->assertEquals(route('admin.support.issueLinks.destroy', ['supportRequest' => $supportRequest->uuid, 'issueLink' => $latest->uuid]), $issueLinks[1]['destroyUrl']);
    }

    #[Test]
    public function it_tells_how_the_status_moved_and_which_issues_came_and_went_newest_first(): void
    {
        $supportRequest = SupportRequest::factory()->create();
        SupportStatusChange::factory()->create(['support_request_id' => $supportRequest->id, 'user_name' => 'Scott Feldt', 'created_at' => now()->subHours(4)]);
        SupportIssueLink::factory()->create([
            'support_request_id' => $supportRequest->id,
            'owner' => 'monicahq',
            'repository' => 'erica',
            'number' => 1287,
            'user_name' => 'Michael Scott',
            'created_at' => now()->subHours(3),
            'unlinked_at' => now()->subHour(),
            'unlinked_by_name' => 'Pam Beesly',
        ]);
        SupportStatusChange::factory()->create(['support_request_id' => $supportRequest->id, 'from_status' => 'to_handle', 'to_status' => 'waiting_on_user', 'user_name' => 'Jim Halpert', 'created_at' => now()->subHours(2)]);

        $history = $this->viewModel($supportRequest)->history();

        $this->assertEquals(['Unlinked monicahq/erica#1287', 'Moved to Waiting on the user', 'Linked monicahq/erica#1287', 'Opened'], array_column($history, 'line'));
        $this->assertEquals(['Pam Beesly', 'Jim Halpert', 'Michael Scott', 'Scott Feldt'], array_column($history, 'by'));
    }

    #[Test]
    public function it_leads_back_to_the_view_the_request_was_opened_from(): void
    {
        $viewModel = $this->viewModel(SupportRequest::factory()->create(), new SupportQueue(view: 'waiting_on_user', linked: 'yes'));

        $this->assertSame('Waiting on the user', $viewModel->viewLabel());
        $this->assertEquals(route('admin.support.index', ['view' => 'waiting_on_user', 'linked' => 'yes']), $viewModel->backUrl());
    }

    private function viewModel(SupportRequest $supportRequest, SupportQueue $queue = new SupportQueue): SupportRequestViewModel
    {
        return new SupportRequestViewModel(
            administrator: User::factory()->create(),
            supportRequest: $supportRequest,
            queue: $queue,
        );
    }
}
