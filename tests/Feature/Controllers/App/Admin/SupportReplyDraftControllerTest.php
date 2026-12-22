<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Admin;

use App\Models\Administrator;
use App\Models\SupportReplyDraft;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportReplyDraftControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_saves_a_draft_and_comes_back_to_the_request(): void
    {
        Queue::fake();
        $supportRequest = SupportRequest::factory()->create();

        $response = $this->actingAs($this->administrator())->put(route('admin.support.draft.update', ['supportRequest' => $supportRequest->uuid]), [
            'body' => 'Your reminders leave at the right hour now, Pam.',
            'status' => 'solved',
        ]);

        $response->assertRedirect(route('admin.support.show', ['supportRequest' => $supportRequest->uuid]));
        $response->assertSessionHas('status', 'Your draft is saved.');
        $this->assertDatabaseHas('support_reply_drafts', [
            'support_request_id' => $supportRequest->id,
            'body' => 'Your reminders leave at the right hour now, Pam.',
        ]);
    }

    #[Test]
    public function it_refuses_a_draft_without_anything_in_it(): void
    {
        $supportRequest = SupportRequest::factory()->create();

        $this->actingAs($this->administrator())->put(route('admin.support.draft.update', ['supportRequest' => $supportRequest->uuid]), [
            'body' => '',
        ])->assertSessionHasErrors(['body']);
    }

    #[Test]
    public function it_discards_the_draft_and_comes_back_to_the_request(): void
    {
        Queue::fake();
        $draft = SupportReplyDraft::factory()->create();

        $response = $this->actingAs($this->administrator())->delete(route('admin.support.draft.destroy', ['supportRequest' => $draft->supportRequest->uuid]));

        $response->assertRedirect(route('admin.support.show', ['supportRequest' => $draft->supportRequest->uuid]));
        $response->assertSessionHas('status', 'Your draft is discarded.');
        $this->assertModelMissing($draft);
    }

    #[Test]
    public function it_answers_not_found_when_there_is_no_draft_to_discard(): void
    {
        $supportRequest = SupportRequest::factory()->create();

        $this->actingAs($this->administrator())
            ->delete(route('admin.support.draft.destroy', ['supportRequest' => $supportRequest->uuid]))
            ->assertNotFound();
    }

    private function administrator(): User
    {
        $user = User::factory()->create();
        Administrator::factory()->create(['user_id' => $user->id]);

        return $user;
    }
}
