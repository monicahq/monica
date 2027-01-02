<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\Admin;

use App\Models\Administrator;
use App\Models\SupportIssueLink;
use App\Models\SupportRequest;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportIssueLinkControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'data' => [
            'type',
            'id',
            'attributes' => ['reference', 'url', 'linked_by', 'linked_at'],
        ],
    ];

    #[Test]
    public function it_links_an_issue(): void
    {
        Queue::fake();
        $supportRequest = SupportRequest::factory()->create();

        $response = $this->withToken($this->administratorKey())->json('POST', "/api/v1/admin/support-requests/{$supportRequest->uuid}/issue-links", [
            'reference' => 'https://github.com/monicahq/erica/issues/1287',
        ]);

        $response->assertCreated();
        $response->assertJsonStructure($this->jsonStructure);
        $response->assertJsonPath('data.attributes.reference', 'monicahq/erica#1287');
        $response->assertJsonPath('data.attributes.url', 'https://github.com/monicahq/erica/issues/1287');
    }

    #[Test]
    public function it_refuses_a_reference_it_cannot_read(): void
    {
        $supportRequest = SupportRequest::factory()->create();

        $this->withToken($this->administratorKey())->json('POST', "/api/v1/admin/support-requests/{$supportRequest->uuid}/issue-links", ['reference' => '#1287'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['reference']);
    }

    #[Test]
    public function it_unlinks_an_issue(): void
    {
        Queue::fake();
        $link = SupportIssueLink::factory()->create();

        $this->withToken($this->administratorKey())->json('DELETE', "/api/v1/admin/support-requests/{$link->supportRequest->uuid}/issue-links/{$link->uuid}")
            ->assertNoContent();

        $this->assertInstanceOf(CarbonImmutable::class, $link->refresh()->unlinked_at);
    }

    private function administratorKey(): string
    {
        $user = User::factory()->create();
        Administrator::factory()->create(['user_id' => $user->id]);

        return $user->createToken('Support desk', ['*', 'administration'])->plainTextToken;
    }
}
