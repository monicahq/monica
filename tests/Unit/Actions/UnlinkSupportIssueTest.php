<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\UnlinkSupportIssue;
use App\Enums\AdministratorActionEnum;
use App\Jobs\LogAdministratorAction;
use App\Models\Administrator;
use App\Models\SupportIssueLink;
use App\Models\SupportRequest;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UnlinkSupportIssueTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_unlinks_an_issue_and_keeps_who_did_it(): void
    {
        Queue::fake();
        $administrator = $this->administrator();
        $supportRequest = SupportRequest::factory()->create();
        $link = SupportIssueLink::factory()->create(['support_request_id' => $supportRequest->id, 'owner' => 'monicahq', 'repository' => 'erica', 'number' => 1287]);

        new UnlinkSupportIssue(
            administrator: $administrator,
            supportRequest: $supportRequest,
            issueLink: $link,
        )->execute();

        $this->assertDatabaseHas('support_issue_links', [
            'id' => $link->id,
            'unlinked_by_user_id' => $administrator->id,
            'unlinked_by_name' => 'Pam Beesly',
        ]);
        $this->assertInstanceOf(CarbonImmutable::class, $link->refresh()->unlinked_at);
        $this->assertCount(0, $supportRequest->activeIssueLinks);
        Queue::assertPushedOn('low', LogAdministratorAction::class, fn (LogAdministratorAction $job): bool => $job->action === AdministratorActionEnum::SupportIssueUnlinked
            && $job->parameters['issue'] === 'monicahq/erica#1287');
    }

    #[Test]
    public function it_does_not_find_a_link_already_unlinked(): void
    {
        $supportRequest = SupportRequest::factory()->create();
        $link = SupportIssueLink::factory()->unlinked()->create(['support_request_id' => $supportRequest->id]);

        $this->expectException(ModelNotFoundException::class);

        new UnlinkSupportIssue(administrator: $this->administrator(), supportRequest: $supportRequest, issueLink: $link)->execute();
    }

    #[Test]
    public function it_does_not_find_a_link_of_another_request(): void
    {
        $link = SupportIssueLink::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new UnlinkSupportIssue(administrator: $this->administrator(), supportRequest: SupportRequest::factory()->create(), issueLink: $link)->execute();
    }

    #[Test]
    public function it_refuses_somebody_who_does_not_run_the_instance(): void
    {
        $link = SupportIssueLink::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        new UnlinkSupportIssue(administrator: User::factory()->create(), supportRequest: $link->supportRequest, issueLink: $link)->execute();
    }

    private function administrator(): User
    {
        $administrator = User::factory()->create(['first_name' => 'Pam', 'last_name' => 'Beesly']);
        Administrator::factory()->create(['user_id' => $administrator->id]);

        return $administrator;
    }
}
