<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\SendSupportReplyDraft;
use App\Enums\SupportRequestStatusEnum;
use App\Models\Administrator;
use App\Models\SupportMessage;
use App\Models\SupportReplyDraft;
use App\Models\SupportRequest;
use App\Models\User;
use App\Notifications\SupportReplySent;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SendSupportReplyDraftTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_sends_the_draft_signed_by_whoever_sends_it(): void
    {
        Queue::fake();
        Notification::fake();
        $dwight = User::factory()->create(['first_name' => 'Dwight', 'last_name' => 'Schrute']);
        Administrator::factory()->create(['user_id' => $dwight->id]);
        $pam = User::factory()->create();
        $supportRequest = SupportRequest::factory()->toHandle()->create(['account_id' => $pam->account_id, 'user_id' => $pam->id]);
        $draft = SupportReplyDraft::factory()->create([
            'support_request_id' => $supportRequest->id,
            'author_name' => 'Michael Scott',
            'body' => 'Your reminders leave at the right hour now.',
        ]);

        $reply = new SendSupportReplyDraft(
            administrator: $dwight,
            supportRequest: $supportRequest,
            statusAfter: SupportRequestStatusEnum::Solved,
        )->execute();

        $this->assertInstanceOf(SupportMessage::class, $reply);
        $this->assertDatabaseHas('support_messages', [
            'id' => $reply->id,
            'kind' => 'reply',
            'author_name' => 'Dwight Schrute',
            'body' => 'Your reminders leave at the right hour now.',
        ]);
        $this->assertModelMissing($draft);
        $this->assertSame(SupportRequestStatusEnum::Solved, $supportRequest->refresh()->status);
        Notification::assertSentTo($pam, SupportReplySent::class, fn (SupportReplySent $notification): bool => $notification->body === 'Your reminders leave at the right hour now.');
    }

    #[Test]
    public function it_refuses_a_request_without_a_draft(): void
    {
        $administrator = User::factory()->create();
        Administrator::factory()->create(['user_id' => $administrator->id]);

        $this->expectException(ModelNotFoundException::class);

        new SendSupportReplyDraft(
            administrator: $administrator,
            supportRequest: SupportRequest::factory()->create(),
        )->execute();
    }

    #[Test]
    public function it_refuses_somebody_who_does_not_run_the_instance(): void
    {
        $draft = SupportReplyDraft::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new SendSupportReplyDraft(
            administrator: User::factory()->create(),
            supportRequest: $draft->supportRequest,
        )->execute();
    }
}
