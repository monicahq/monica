<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Mcp\Tools;

use App\Mcp\Servers\MonicaServer;
use App\Mcp\Tools\AddSupportNote;
use App\Mcp\Tools\ChangeSupportRequestStatus;
use App\Mcp\Tools\DiscardSupportReplyDraft;
use App\Mcp\Tools\GetSupportQueueRequest;
use App\Mcp\Tools\LinkSupportIssue;
use App\Mcp\Tools\ListSupportQueue;
use App\Mcp\Tools\SaveSupportReplyDraft;
use App\Mcp\Tools\SendSupportReply;
use App\Mcp\Tools\SendSupportReplyDraft;
use App\Mcp\Tools\UnlinkSupportIssue;
use App\Models\Administrator;
use App\Models\SupportMessage;
use App\Models\SupportReplyDraft;
use App\Models\SupportRequest;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\PersonalAccessToken;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportQueueToolsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lets_an_administrator_key_work_the_queue_of_every_account(): void
    {
        Queue::fake();
        Notification::fake();
        $supportRequest = SupportRequest::factory()->toHandle()->create(['subject' => 'vCard import stops at 50']);
        SupportMessage::factory()->note()->create(['support_request_id' => $supportRequest->id, 'body' => 'Probably the embedded photo.']);
        $administrator = $this->holding(['*', 'administration'], administrator: true);

        MonicaServer::actingAs($administrator)->tool(ListSupportQueue::class, [])->assertOk()->assertSee('vCard import stops at 50');
        MonicaServer::actingAs($administrator)->tool(GetSupportQueueRequest::class, ['support_request' => $supportRequest->uuid])->assertOk()->assertSee('Probably the embedded photo.');
        MonicaServer::actingAs($administrator)->tool(AddSupportNote::class, ['support_request' => $supportRequest->uuid, 'body' => 'Asked for the file.'])->assertOk();
        MonicaServer::actingAs($administrator)->tool(SendSupportReply::class, ['support_request' => $supportRequest->uuid, 'body' => 'Could you send the file?'])->assertOk();
        MonicaServer::actingAs($administrator)->tool(ChangeSupportRequestStatus::class, ['support_request' => $supportRequest->uuid, 'status' => 'solved'])->assertOk();

        $this->assertEquals('solved', $supportRequest->refresh()->status->value);
    }

    #[Test]
    public function it_lets_an_administrator_key_link_and_unlink_a_github_issue(): void
    {
        Queue::fake();
        $supportRequest = SupportRequest::factory()->create();
        $administrator = $this->holding(['*', 'administration'], administrator: true);

        MonicaServer::actingAs($administrator)->tool(LinkSupportIssue::class, ['support_request' => $supportRequest->uuid, 'reference' => 'monicahq/erica#1287'])
            ->assertOk()
            ->assertSee('monicahq/erica#1287');
        $issueLink = $supportRequest->activeIssueLinks()->sole();
        MonicaServer::actingAs($administrator)->tool(UnlinkSupportIssue::class, ['support_request' => $supportRequest->uuid, 'issue_link' => $issueLink->uuid])
            ->assertOk()
            ->assertSee('Issue unlinked.');
        MonicaServer::actingAs($administrator)->tool(UnlinkSupportIssue::class, ['support_request' => $supportRequest->uuid, 'issue_link' => $issueLink->uuid])
            ->assertHasErrors(['That linked issue does not exist.']);

        $this->assertInstanceOf(CarbonImmutable::class, $issueLink->refresh()->unlinked_at);
    }

    #[Test]
    public function it_lets_an_administrator_key_save_send_and_discard_a_draft_reply(): void
    {
        Queue::fake();
        Notification::fake();
        $supportRequest = SupportRequest::factory()->toHandle()->create();
        $administrator = $this->holding(['*', 'administration'], administrator: true);

        MonicaServer::actingAs($administrator)->tool(SaveSupportReplyDraft::class, ['support_request' => $supportRequest->uuid, 'body' => 'Your reminders leave at the right hour now.'])
            ->assertOk()
            ->assertSee('Your reminders leave at the right hour now.');
        MonicaServer::actingAs($administrator)->tool(GetSupportQueueRequest::class, ['support_request' => $supportRequest->uuid])
            ->assertOk()
            ->assertSee('reply_draft');
        MonicaServer::actingAs($administrator)->tool(SendSupportReplyDraft::class, ['support_request' => $supportRequest->uuid, 'status' => 'solved'])
            ->assertOk();
        MonicaServer::actingAs($administrator)->tool(SendSupportReplyDraft::class, ['support_request' => $supportRequest->uuid])
            ->assertHasErrors(['That support request holds no draft reply.']);

        SupportReplyDraft::factory()->create(['support_request_id' => $supportRequest->id]);
        MonicaServer::actingAs($administrator)->tool(DiscardSupportReplyDraft::class, ['support_request' => $supportRequest->uuid])
            ->assertOk()
            ->assertSee('Draft discarded.');
        MonicaServer::actingAs($administrator)->tool(DiscardSupportReplyDraft::class, ['support_request' => $supportRequest->uuid])
            ->assertHasErrors(['That support request holds no draft reply.']);

        $this->assertDatabaseCount('support_reply_drafts', 0);
    }

    #[Test]
    public function it_keeps_the_queue_closed_to_a_key_without_the_administration_scope(): void
    {
        $administrator = $this->holding(['*'], administrator: true);

        MonicaServer::actingAs($administrator)->tool(ListSupportQueue::class, [])->assertHasErrors();
    }

    #[Test]
    public function it_keeps_the_queue_closed_while_support_is_switched_off(): void
    {
        config(['monica.support_enabled' => false]);
        $administrator = $this->holding(['*', 'administration'], administrator: true);

        MonicaServer::actingAs($administrator)->tool(ListSupportQueue::class, [])->assertHasErrors();
    }

    #[Test]
    public function it_keeps_the_queue_closed_to_somebody_who_does_not_run_the_instance(): void
    {
        $dwight = $this->holding(['*', 'administration'], administrator: false);

        MonicaServer::actingAs($dwight)->tool(ListSupportQueue::class, [])->assertHasErrors();
    }

    /** @param  list<string>  $abilities */
    private function holding(array $abilities, bool $administrator): User
    {
        $user = User::factory()->create();

        if ($administrator) {
            Administrator::factory()->create(['user_id' => $user->id]);
        }

        $plainText = $user->createToken('Support desk', $abilities)->plainTextToken;

        return $user->withAccessToken(PersonalAccessToken::findToken($plainText));
    }
}
