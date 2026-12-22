<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\DiscardSupportReplyDraft;
use App\Enums\AdministratorActionEnum;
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

final class DiscardSupportReplyDraftTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_discards_the_draft_without_telling_the_user(): void
    {
        Queue::fake();
        Notification::fake();
        $draft = SupportReplyDraft::factory()->create(['body' => 'Dwight wrote this and nobody agreed.']);

        new DiscardSupportReplyDraft(
            administrator: $this->administrator(),
            supportRequest: $draft->supportRequest,
        )->execute();

        $this->assertModelMissing($draft);
        $this->assertDatabaseCount('support_messages', 0);
        Notification::assertNothingSent();
        Queue::assertPushedOn('low', LogAdministratorAction::class, fn (LogAdministratorAction $job): bool => $job->action === AdministratorActionEnum::SupportReplyDraftDiscarded);
    }

    #[Test]
    public function it_refuses_a_request_without_a_draft(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new DiscardSupportReplyDraft(
            administrator: $this->administrator(),
            supportRequest: SupportRequest::factory()->create(),
        )->execute();
    }

    #[Test]
    public function it_refuses_somebody_who_does_not_run_the_instance(): void
    {
        $draft = SupportReplyDraft::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new DiscardSupportReplyDraft(
            administrator: User::factory()->create(),
            supportRequest: $draft->supportRequest,
        )->execute();
    }

    private function administrator(): User
    {
        $user = User::factory()->create();
        Administrator::factory()->create(['user_id' => $user->id]);

        return $user;
    }
}
