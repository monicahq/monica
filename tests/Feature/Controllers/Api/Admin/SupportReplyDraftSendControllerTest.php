<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\Admin;

use App\Models\Administrator;
use App\Models\SupportReplyDraft;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportReplyDraftSendControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_sends_the_draft_as_a_reply(): void
    {
        Queue::fake();
        Notification::fake();
        $draft = SupportReplyDraft::factory()->create(['body' => 'Your reminders leave at the right hour now.']);

        $response = $this->withToken($this->administratorKey())->json('POST', "/api/v1/admin/support-requests/{$draft->supportRequest->uuid}/draft/send", [
            'status' => 'solved',
        ]);

        $response->assertCreated();
        $response->assertJsonStructure(['data' => ['type', 'id', 'attributes' => ['body']]]);
        $response->assertJsonPath('data.attributes.body', 'Your reminders leave at the right hour now.');
        $this->assertModelMissing($draft);
        $this->assertEquals('solved', $draft->supportRequest->refresh()->status->value);
    }

    #[Test]
    public function it_refuses_a_status_that_does_not_exist(): void
    {
        $draft = SupportReplyDraft::factory()->create();

        $this->withToken($this->administratorKey())->json('POST', "/api/v1/admin/support-requests/{$draft->supportRequest->uuid}/draft/send", ['status' => 'Scranton'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);
    }

    #[Test]
    public function it_answers_not_found_when_there_is_no_draft_to_send(): void
    {
        $supportRequest = SupportRequest::factory()->create();

        $this->withToken($this->administratorKey())->json('POST', "/api/v1/admin/support-requests/{$supportRequest->uuid}/draft/send")
            ->assertNotFound();
    }

    private function administratorKey(): string
    {
        $user = User::factory()->create();
        Administrator::factory()->create(['user_id' => $user->id]);

        return $user->createToken('Support desk', ['*', 'administration'])->plainTextToken;
    }
}
