<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\SaveSupportReplyDraft;
use App\Enums\AdministratorActionEnum;
use App\Enums\SupportRequestStatusEnum;
use App\Jobs\LogAdministratorAction;
use App\Models\Administrator;
use App\Models\SupportReplyDraft;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SaveSupportReplyDraftTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_saves_a_draft_without_sending_anything(): void
    {
        Notification::fake();
        Queue::fake();
        $administrator = User::factory()->create(['first_name' => 'Michael', 'last_name' => 'Scott']);
        Administrator::factory()->create(['user_id' => $administrator->id]);
        $supportRequest = SupportRequest::factory()->toHandle()->create(['last_activity_at' => '2026-12-01 09:00:00']);

        $draft = new SaveSupportReplyDraft(
            administrator: $administrator,
            supportRequest: $supportRequest,
            body: "  Your reminders leave at the right hour now, Pam.\n",
        )->execute();

        $this->assertInstanceOf(SupportReplyDraft::class, $draft);
        $this->assertDatabaseHas('support_reply_drafts', [
            'id' => $draft->id,
            'support_request_id' => $supportRequest->id,
            'author_user_id' => $administrator->id,
            'author_name' => 'Michael Scott',
            'body' => 'Your reminders leave at the right hour now, Pam.',
        ]);
        $supportRequest->refresh();
        $this->assertSame(SupportRequestStatusEnum::ToHandle, $supportRequest->status);
        $this->assertEquals('2026-12-01 09:00:00', $supportRequest->last_activity_at->format('Y-m-d H:i:s'));
        $this->assertDatabaseCount('support_messages', 0);
        Notification::assertNothingSent();
        Queue::assertPushedOn('low', LogAdministratorAction::class, fn (LogAdministratorAction $job): bool => $job->action === AdministratorActionEnum::SupportReplyDraftSaved);
    }

    #[Test]
    public function it_replaces_the_draft_already_there_and_names_who_saved_it_last(): void
    {
        Queue::fake();
        $dwight = User::factory()->create(['first_name' => 'Dwight', 'last_name' => 'Schrute']);
        Administrator::factory()->create(['user_id' => $dwight->id]);
        $supportRequest = SupportRequest::factory()->create();
        $existing = SupportReplyDraft::factory()->create([
            'support_request_id' => $supportRequest->id,
            'author_name' => 'Michael Scott',
            'body' => 'First attempt.',
        ]);

        $draft = new SaveSupportReplyDraft(
            administrator: $dwight,
            supportRequest: $supportRequest,
            body: 'Second attempt, with facts.',
        )->execute();

        $this->assertEquals($existing->id, $draft->id);
        $this->assertDatabaseCount('support_reply_drafts', 1);
        $this->assertDatabaseHas('support_reply_drafts', [
            'id' => $existing->id,
            'author_user_id' => $dwight->id,
            'author_name' => 'Dwight Schrute',
            'body' => 'Second attempt, with facts.',
        ]);
    }

    #[Test]
    public function it_refuses_somebody_who_does_not_run_the_instance(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new SaveSupportReplyDraft(
            administrator: User::factory()->create(),
            supportRequest: SupportRequest::factory()->create(),
            body: 'Dwight was here.',
        )->execute();
    }
}
