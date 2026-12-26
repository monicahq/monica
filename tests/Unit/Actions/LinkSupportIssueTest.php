<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\LinkSupportIssue;
use App\Enums\AdministratorActionEnum;
use App\Enums\SupportRequestStatusEnum;
use App\Jobs\LogAdministratorAction;
use App\Models\Administrator;
use App\Models\SupportIssueLink;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LinkSupportIssueTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_links_a_request_to_the_issue_it_waits_on(): void
    {
        Queue::fake();
        $administrator = $this->administrator();
        $supportRequest = SupportRequest::factory()->toHandle()->create(['last_activity_at' => now()->subDay()]);
        $lastActivity = $supportRequest->last_activity_at;

        $link = new LinkSupportIssue(
            administrator: $administrator,
            supportRequest: $supportRequest,
            reference: 'https://github.com/monicahq/erica/issues/1287',
        )->execute();

        $this->assertInstanceOf(SupportIssueLink::class, $link);
        $this->assertDatabaseHas('support_issue_links', [
            'id' => $link->id,
            'support_request_id' => $supportRequest->id,
            'owner' => 'monicahq',
            'repository' => 'erica',
            'number' => 1287,
            'user_id' => $administrator->id,
            'user_name' => 'Michael Scott',
            'unlinked_at' => null,
        ]);
        $supportRequest->refresh();
        $this->assertSame(SupportRequestStatusEnum::ToHandle, $supportRequest->status);
        $this->assertEqualsWithDelta($lastActivity->timestamp, $supportRequest->last_activity_at->timestamp, 1);
        Queue::assertPushedOn('low', LogAdministratorAction::class, fn (LogAdministratorAction $job): bool => $job->action === AdministratorActionEnum::SupportIssueLinked
            && $job->parameters['issue'] === 'monicahq/erica#1287');
    }

    #[Test]
    public function it_links_several_issues_to_one_request(): void
    {
        Queue::fake();
        $administrator = $this->administrator();
        $supportRequest = SupportRequest::factory()->create();

        new LinkSupportIssue(administrator: $administrator, supportRequest: $supportRequest, reference: 'monicahq/erica#1287')->execute();
        new LinkSupportIssue(administrator: $administrator, supportRequest: $supportRequest, reference: 'monicahq/monica#8070')->execute();

        $this->assertEquals(['monicahq/erica#1287', 'monicahq/monica#8070'], $supportRequest->activeIssueLinks->pluck('reference')->all());
    }

    #[Test]
    public function it_refuses_an_issue_already_linked_whatever_its_case(): void
    {
        Queue::fake();
        $supportRequest = SupportRequest::factory()->create();
        SupportIssueLink::factory()->create(['support_request_id' => $supportRequest->id, 'owner' => 'monicahq', 'repository' => 'erica', 'number' => 1287]);

        try {
            new LinkSupportIssue(administrator: $this->administrator(), supportRequest: $supportRequest, reference: 'MonicaHQ/Erica#1287')->execute();
            $this->fail('The second link was accepted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('reference', $exception->errors());
        }

        $this->assertDatabaseCount('support_issue_links', 1);
    }

    #[Test]
    public function it_links_an_issue_again_once_it_was_unlinked(): void
    {
        Queue::fake();
        $supportRequest = SupportRequest::factory()->create();
        SupportIssueLink::factory()->unlinked()->create(['support_request_id' => $supportRequest->id, 'owner' => 'monicahq', 'repository' => 'erica', 'number' => 1287]);

        new LinkSupportIssue(administrator: $this->administrator(), supportRequest: $supportRequest, reference: 'monicahq/erica#1287')->execute();

        $this->assertDatabaseCount('support_issue_links', 2);
        $this->assertCount(1, $supportRequest->activeIssueLinks);
    }

    #[Test]
    public function it_refuses_what_is_not_a_github_issue(): void
    {
        $this->expectException(ValidationException::class);

        new LinkSupportIssue(administrator: $this->administrator(), supportRequest: SupportRequest::factory()->create(), reference: '#1287')->execute();
    }

    #[Test]
    public function it_refuses_somebody_who_does_not_run_the_instance(): void
    {
        $this->expectException(ModelNotFoundException::class);

        new LinkSupportIssue(administrator: User::factory()->create(), supportRequest: SupportRequest::factory()->create(), reference: 'monicahq/erica#1287')->execute();
    }

    private function administrator(): User
    {
        $administrator = User::factory()->create(['first_name' => 'Michael', 'last_name' => 'Scott']);
        Administrator::factory()->create(['user_id' => $administrator->id]);

        return $administrator;
    }
}
