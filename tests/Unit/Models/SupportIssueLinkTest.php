<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Models\SupportIssueLink;
use App\Models\SupportRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportIssueLinkTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_is_written_the_way_github_writes_it(): void
    {
        $link = SupportIssueLink::factory()->make(['owner' => 'monicahq', 'repository' => 'erica', 'number' => 1287]);

        $this->assertEquals('monicahq/erica#1287', $link->reference);
    }

    #[Test]
    public function it_opens_the_issue_on_github(): void
    {
        $link = SupportIssueLink::factory()->make(['owner' => 'monicahq', 'repository' => 'erica', 'number' => 1287]);

        $this->assertEquals('https://github.com/monicahq/erica/issues/1287', $link->url);
    }

    #[Test]
    public function it_counts_only_while_it_is_not_unlinked(): void
    {
        $request = SupportRequest::factory()->create();
        $active = SupportIssueLink::factory()->create(['support_request_id' => $request->id]);
        SupportIssueLink::factory()->unlinked()->create(['support_request_id' => $request->id]);

        $this->assertEquals([$active->id], $request->activeIssueLinks()->pluck('id')->all());
        $this->assertCount(2, $request->issueLinks);
    }
}
