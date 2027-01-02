<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\Admin;

use App\Models\Administrator;
use App\Models\SupportIssueLink;
use App\Models\SupportMessage;
use App\Models\SupportReplyDraft;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportRequestControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_queue_with_a_count_per_view(): void
    {
        SupportRequest::factory()->toHandle()->create();
        SupportRequest::factory()->waitingOnUser()->create();

        $response = $this->withToken($this->administratorKey(['*', 'administration']))->json('GET', '/api/v1/admin/support-requests');

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('meta.counts', ['to_handle' => 1, 'waiting_on_user' => 1, 'solved' => 0, 'all' => 2]);
        $response->assertJsonPath('data.0.attributes.has_draft', false);
    }

    #[Test]
    public function it_tells_in_the_queue_which_requests_hold_a_draft_reply(): void
    {
        $draft = SupportReplyDraft::factory()->create(['support_request_id' => SupportRequest::factory()->toHandle()->create()->id]);

        $this->withToken($this->administratorKey(['*', 'administration']))->json('GET', '/api/v1/admin/support-requests')
            ->assertJsonPath('data.0.id', $draft->supportRequest->uuid)
            ->assertJsonPath('data.0.attributes.has_draft', true);
    }

    #[Test]
    public function it_shows_a_request_with_its_notes_and_its_history(): void
    {
        $supportRequest = SupportRequest::factory()->create();
        SupportMessage::factory()->note()->create(['support_request_id' => $supportRequest->id, 'body' => 'Check the domain reputation first.']);

        $response = $this->withToken($this->administratorKey(['*', 'administration']))->json('GET', "/api/v1/admin/support-requests/{$supportRequest->uuid}");

        $response->assertOk();
        $response->assertJsonStructure(['data' => ['attributes' => ['messages', 'context', 'status_changes', 'user' => ['name', 'email']]]]);
        $response->assertJsonPath('data.attributes.messages.0.attributes.kind', 'note');
    }

    #[Test]
    public function it_shows_the_issues_a_request_waits_on(): void
    {
        $supportRequest = SupportRequest::factory()->create();
        SupportIssueLink::factory()->create(['support_request_id' => $supportRequest->id, 'owner' => 'monicahq', 'repository' => 'erica', 'number' => 1287]);

        $response = $this->withToken($this->administratorKey(['*', 'administration']))->json('GET', "/api/v1/admin/support-requests/{$supportRequest->uuid}");

        $response->assertJsonCount(1, 'data.attributes.issue_links');
        $response->assertJsonPath('data.attributes.issue_links.0.attributes.reference', 'monicahq/erica#1287');
    }

    #[Test]
    public function it_shows_the_draft_reply_of_a_request(): void
    {
        $draft = SupportReplyDraft::factory()->create(['author_name' => 'Michael Scott', 'body' => 'Your reminders leave at the right hour now.']);

        $response = $this->withToken($this->administratorKey(['*', 'administration']))->json('GET', "/api/v1/admin/support-requests/{$draft->supportRequest->uuid}");

        $response->assertJsonStructure(['data' => ['attributes' => ['reply_draft' => ['type', 'id', 'attributes' => ['body', 'saved_by', 'saved_at']]]]]);
        $response->assertJsonPath('data.attributes.reply_draft.attributes.body', 'Your reminders leave at the right hour now.');
        $response->assertJsonPath('data.attributes.reply_draft.attributes.saved_by', 'Michael Scott');
    }

    #[Test]
    public function it_shows_no_draft_when_nobody_saved_one(): void
    {
        $supportRequest = SupportRequest::factory()->create();

        $this->withToken($this->administratorKey(['*', 'administration']))->json('GET', "/api/v1/admin/support-requests/{$supportRequest->uuid}")
            ->assertJsonPath('data.attributes.reply_draft', null);
    }

    #[Test]
    public function it_replies_adds_a_note_and_moves_a_request(): void
    {
        Queue::fake();
        Notification::fake();
        $supportRequest = SupportRequest::factory()->toHandle()->create();
        $key = $this->administratorKey(['*', 'administration']);

        $this->withToken($key)->json('POST', "/api/v1/admin/support-requests/{$supportRequest->uuid}/replies", ['body' => 'Could you send the file?'])
            ->assertCreated()
            ->assertJsonPath('data.attributes.kind', 'reply');
        $this->withToken($key)->json('POST', "/api/v1/admin/support-requests/{$supportRequest->uuid}/notes", ['body' => 'Probably the photo.'])
            ->assertCreated()
            ->assertJsonPath('data.attributes.kind', 'note');
        $this->withToken($key)->json('PUT', "/api/v1/admin/support-requests/{$supportRequest->uuid}/status", ['status' => 'solved'])
            ->assertOk()
            ->assertJsonPath('data.attributes.status', 'solved');
    }

    #[Test]
    public function it_is_closed_to_a_key_without_the_administration_scope(): void
    {
        $this->withToken($this->administratorKey(['*']))->json('GET', '/api/v1/admin/support-requests')->assertNotFound();
    }

    #[Test]
    public function it_is_closed_to_somebody_who_does_not_run_the_instance(): void
    {
        $dwight = User::factory()->create();

        $this->withToken($dwight->createToken('Dwight’s script', ['*', 'administration'])->plainTextToken)
            ->json('GET', '/api/v1/admin/support-requests')
            ->assertNotFound();
    }

    /** @param  list<string>  $abilities */
    private function administratorKey(array $abilities): string
    {
        $user = User::factory()->create();
        Administrator::factory()->create(['user_id' => $user->id]);

        return $user->createToken('Support desk', $abilities)->plainTextToken;
    }
}
