<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Admin;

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

    #[Test]
    public function it_links_an_issue_and_comes_back_to_the_request(): void
    {
        Queue::fake();
        $supportRequest = SupportRequest::factory()->create();

        $response = $this->actingAs($this->administrator())->post(route('admin.support.issueLinks.create', ['supportRequest' => $supportRequest->uuid]), [
            'reference' => 'monicahq/erica#1287',
        ]);

        $response->assertRedirect(route('admin.support.show', ['supportRequest' => $supportRequest->uuid]));
        $response->assertSessionHas('status', 'Issue linked.');
        $this->assertDatabaseHas('support_issue_links', ['support_request_id' => $supportRequest->id, 'number' => 1287]);
    }

    #[Test]
    public function it_refuses_a_reference_without_anything_in_it(): void
    {
        $supportRequest = SupportRequest::factory()->create();

        $this->actingAs($this->administrator())->post(route('admin.support.issueLinks.create', ['supportRequest' => $supportRequest->uuid]), [
            'reference' => '',
        ])->assertSessionHasErrors(['reference']);
    }

    #[Test]
    public function it_puts_the_refusal_of_the_action_under_the_field(): void
    {
        $supportRequest = SupportRequest::factory()->create();

        $this->actingAs($this->administrator())
            ->from(route('admin.support.show', ['supportRequest' => $supportRequest->uuid]))
            ->post(route('admin.support.issueLinks.create', ['supportRequest' => $supportRequest->uuid]), ['reference' => '#1287'])
            ->assertRedirect(route('admin.support.show', ['supportRequest' => $supportRequest->uuid]))
            ->assertSessionHasErrors(['reference'])
            ->assertSessionHasInput('reference', '#1287');
    }

    #[Test]
    public function it_unlinks_an_issue(): void
    {
        Queue::fake();
        $link = SupportIssueLink::factory()->create();

        $response = $this->actingAs($this->administrator())->delete(route('admin.support.issueLinks.destroy', [
            'supportRequest' => $link->supportRequest->uuid,
            'issueLink' => $link->uuid,
        ]));

        $response->assertRedirect(route('admin.support.show', ['supportRequest' => $link->supportRequest->uuid]));
        $response->assertSessionHas('status', 'Issue unlinked.');
        $this->assertInstanceOf(CarbonImmutable::class, $link->refresh()->unlinked_at);
    }

    private function administrator(): User
    {
        $user = User::factory()->create();
        Administrator::factory()->create(['user_id' => $user->id]);

        return $user;
    }
}
