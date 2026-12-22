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
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportReplyDraftControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'data' => [
            'type',
            'id',
            'attributes' => ['body', 'saved_by', 'saved_at'],
        ],
    ];

    #[Test]
    public function it_saves_a_draft(): void
    {
        Queue::fake();
        $supportRequest = SupportRequest::factory()->create();

        $response = $this->withToken($this->administratorKey())->json('PUT', "/api/v1/admin/support-requests/{$supportRequest->uuid}/draft", [
            'body' => 'Your reminders leave at the right hour now, Pam.',
        ]);

        $response->assertOk();
        $response->assertJsonStructure($this->jsonStructure);
        $response->assertJsonPath('data.attributes.body', 'Your reminders leave at the right hour now, Pam.');
        $response->assertJsonPath('data.attributes.saved_by', 'Michael Scott');
    }

    #[Test]
    public function it_refuses_a_draft_without_anything_in_it(): void
    {
        $supportRequest = SupportRequest::factory()->create();

        $this->withToken($this->administratorKey())->json('PUT', "/api/v1/admin/support-requests/{$supportRequest->uuid}/draft", ['body' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['body']);
    }

    #[Test]
    public function it_discards_a_draft(): void
    {
        Queue::fake();
        $draft = SupportReplyDraft::factory()->create();

        $this->withToken($this->administratorKey())->json('DELETE', "/api/v1/admin/support-requests/{$draft->supportRequest->uuid}/draft")
            ->assertNoContent();

        $this->assertModelMissing($draft);
    }

    #[Test]
    public function it_answers_not_found_when_there_is_no_draft_to_discard(): void
    {
        $supportRequest = SupportRequest::factory()->create();

        $this->withToken($this->administratorKey())->json('DELETE', "/api/v1/admin/support-requests/{$supportRequest->uuid}/draft")
            ->assertNotFound();
    }

    private function administratorKey(): string
    {
        $user = User::factory()->create(['first_name' => 'Michael', 'last_name' => 'Scott']);
        Administrator::factory()->create(['user_id' => $user->id]);

        return $user->createToken('Support desk', ['*', 'administration'])->plainTextToken;
    }
}
