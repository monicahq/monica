<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\SendSupportReply;
use App\Enums\AdministratorActionEnum;
use App\Enums\SupportRequestStatusEnum;
use App\Jobs\LogAdministratorAction;
use App\Models\Administrator;
use App\Models\SupportReplyDraft;
use App\Models\SupportRequest;
use App\Models\User;
use App\Notifications\SupportReplySent;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SendSupportReplyTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_answers_the_user_and_waits_on_them(): void
    {
        Queue::fake();
        Notification::fake();
        $administrator = $this->administrator('Jim', 'Halpert');
        $michael = User::factory()->create();
        $supportRequest = SupportRequest::factory()->toHandle()->create(['account_id' => $michael->account_id, 'user_id' => $michael->id]);

        $reply = new SendSupportReply(
            administrator: $administrator,
            supportRequest: $supportRequest,
            body: 'Could you send the file, or the first contact after the 50th?',
        )->execute();

        $this->assertDatabaseHas('support_messages', [
            'id' => $reply->id,
            'author_name' => 'Jim Halpert',
            'kind' => 'reply',
        ]);
        $this->assertSame(SupportRequestStatusEnum::WaitingOnUser, $supportRequest->refresh()->status);
        $this->assertDatabaseHas('support_status_changes', [
            'support_request_id' => $supportRequest->id,
            'from_status' => 'to_handle',
            'to_status' => 'waiting_on_user',
            'user_name' => 'Jim Halpert',
        ]);
        Notification::assertSentTo($michael, SupportReplySent::class, fn (SupportReplySent $notification): bool => $notification->body === 'Could you send the file, or the first contact after the 50th?');
        Queue::assertPushedOn('low', LogAdministratorAction::class, fn (LogAdministratorAction $job): bool => $job->action === AdministratorActionEnum::SupportReplySent);
    }

    #[Test]
    public function it_keeps_the_reply_exactly_as_it_was_written(): void
    {
        Queue::fake();
        Notification::fake();
        $michael = User::factory()->create();
        $supportRequest = SupportRequest::factory()->toHandle()->create(['account_id' => $michael->account_id, 'user_id' => $michael->id]);

        $reply = new SendSupportReply(
            administrator: $this->administrator('Jim', 'Halpert'),
            supportRequest: $supportRequest,
            body: '**Step 1.** Jim put <b>my stapler</b> in jello, and a < b.',
        )->execute();

        $this->assertDatabaseHas('support_messages', [
            'id' => $reply->id,
            'body' => '**Step 1.** Jim put <b>my stapler</b> in jello, and a < b.',
        ]);
    }

    #[Test]
    public function it_moves_the_request_to_the_status_chosen_with_the_reply(): void
    {
        Queue::fake();
        Notification::fake();
        $supportRequest = SupportRequest::factory()->toHandle()->create();

        new SendSupportReply(
            administrator: $this->administrator('Pam', 'Beesly'),
            supportRequest: $supportRequest,
            body: 'Access is given per vault. A second vault with only that contact does it.',
            statusAfter: SupportRequestStatusEnum::Solved,
        )->execute();

        $this->assertSame(SupportRequestStatusEnum::Solved, $supportRequest->refresh()->status);
        $this->assertInstanceOf(CarbonImmutable::class, $supportRequest->solved_at);
    }

    #[Test]
    public function it_deletes_the_draft_it_sends(): void
    {
        Queue::fake();
        Notification::fake();
        $draft = SupportReplyDraft::factory()->create(['body' => 'Your reminders leave at the right hour now.']);

        new SendSupportReply(
            administrator: $this->administrator('Jim', 'Halpert'),
            supportRequest: $draft->supportRequest,
            body: $draft->body,
            draft: $draft,
        )->execute();

        $this->assertModelMissing($draft);
    }

    #[Test]
    public function it_leaves_alone_a_draft_it_was_not_given(): void
    {
        Queue::fake();
        Notification::fake();
        $draft = SupportReplyDraft::factory()->create(['body' => 'Michael is still writing this one.']);

        new SendSupportReply(
            administrator: $this->administrator('Jim', 'Halpert'),
            supportRequest: $draft->supportRequest,
            body: 'A quick question first: which time zone are you in?',
        )->execute();

        $this->assertModelExists($draft);
    }

    #[Test]
    public function it_sends_nothing_when_the_draft_was_sent_or_discarded_in_the_meantime(): void
    {
        Notification::fake();
        $draft = SupportReplyDraft::factory()->create(['body' => 'Your reminders leave at the right hour now.']);
        SupportReplyDraft::query()->whereKey($draft->id)->delete();

        try {
            new SendSupportReply(
                administrator: $this->administrator('Jim', 'Halpert'),
                supportRequest: $draft->supportRequest,
                body: $draft->body,
                draft: $draft,
            )->execute();

            $this->fail('A draft already gone was sent.');
        } catch (ModelNotFoundException) {
            $this->assertDatabaseMissing('support_messages', ['support_request_id' => $draft->support_request_id]);
            Notification::assertNothingSent();
        }
    }

    #[Test]
    public function it_sends_nothing_when_the_draft_was_saved_again_since_it_was_read(): void
    {
        Notification::fake();
        $draft = SupportReplyDraft::factory()->create(['body' => 'Your reminders leave at the right hour now.', 'updated_at' => now()->subMinute()]);
        SupportReplyDraft::query()->whereKey($draft->id)->update(['body' => 'Dwight rewrote this one.', 'updated_at' => now()]);

        try {
            new SendSupportReply(
                administrator: $this->administrator('Jim', 'Halpert'),
                supportRequest: $draft->supportRequest,
                body: $draft->body,
                draft: $draft,
            )->execute();

            $this->fail('A draft saved again was overwritten.');
        } catch (ModelNotFoundException) {
            $this->assertDatabaseHas('support_reply_drafts', ['id' => $draft->id, 'body' => 'Dwight rewrote this one.']);
            $this->assertDatabaseMissing('support_messages', ['support_request_id' => $draft->support_request_id]);
            Notification::assertNothingSent();
        }
    }

    #[Test]
    public function it_refuses_the_draft_of_another_request(): void
    {
        $draft = SupportReplyDraft::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new SendSupportReply(
            administrator: $this->administrator('Jim', 'Halpert'),
            supportRequest: SupportRequest::factory()->create(),
            body: $draft->body,
            draft: $draft,
        )->execute();
    }

    #[Test]
    public function it_refuses_somebody_who_does_not_run_the_instance(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new SendSupportReply(
            administrator: User::factory()->create(),
            supportRequest: SupportRequest::factory()->create(),
            body: 'Dwight here, I can help.',
        )->execute();
    }

    private function administrator(string $firstName, string $lastName): User
    {
        $user = User::factory()->create(['first_name' => $firstName, 'last_name' => $lastName]);
        Administrator::factory()->create(['user_id' => $user->id]);

        return $user;
    }
}
