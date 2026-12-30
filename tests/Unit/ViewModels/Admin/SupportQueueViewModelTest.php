<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Admin;

use App\Helpers\SupportQueue;
use App\Models\SupportMessage;
use App\Models\SupportRequest;
use App\Models\User;
use App\ViewModels\Admin\SupportQueueViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SupportQueueViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_oldest_request_first_and_counts_every_view(): void
    {
        $angela = User::factory()->create(['first_name' => 'Angela', 'last_name' => 'Martin']);
        SupportRequest::factory()->toHandle()->create(['subject' => 'Reminders not received', 'created_at' => now()->subHours(3)]);
        SupportRequest::factory()->toHandle()->create(['account_id' => $angela->account_id, 'user_id' => $angela->id, 'number' => 906545, 'subject' => 'vCard import stops at 50', 'created_at' => now()->subDays(8)]);

        $viewModel = new SupportQueueViewModel(queue: new SupportQueue);
        $row = $viewModel->rows()[0];

        $this->assertEquals(['vCard import stops at 50', 'Reminders not received'], array_column($viewModel->rows(), 'subject'));
        $this->assertEquals('MON-906545', $row['reference']);
        $this->assertEquals('Angela Martin', $row['name']);
        $this->assertEquals('Free plan', $row['access']);
        $this->assertEquals('1 week ago', $row['age']);
        $this->assertEquals(['To handle', 'Waiting on the user', 'Solved', 'All'], array_column($viewModel->views(), 'label'));
    }

    #[Test]
    public function it_reads_the_access_of_twenty_five_rows_without_a_query_per_row(): void
    {
        SupportRequest::factory()->toHandle()->create();
        (new SupportQueueViewModel(queue: new SupportQueue))->rows();

        DB::flushQueryLog();
        DB::enableQueryLog();
        $oneRow = (new SupportQueueViewModel(queue: new SupportQueue))->rows();
        $queriesForOneRow = count(DB::getRawQueryLog());
        DB::disableQueryLog();

        SupportRequest::factory()->count(24)->toHandle()->create();

        DB::flushQueryLog();
        DB::enableQueryLog();
        $rows = (new SupportQueueViewModel(queue: new SupportQueue))->rows();
        $queriesForTwentyFiveRows = count(DB::getRawQueryLog());
        DB::disableQueryLog();

        $this->assertCount(1, $oneRow);
        $this->assertCount(25, $rows);
        $this->assertSame(['Free plan'], array_values(array_unique(array_column($rows, 'access'))));
        $this->assertSame($queriesForOneRow, $queriesForTwentyFiveRows);
    }

    #[Test]
    public function it_filters_on_whether_a_request_is_linked_to_github(): void
    {
        $viewModel = new SupportQueueViewModel(queue: new SupportQueue);

        $this->assertEquals(['', 'yes', 'no'], array_column($viewModel->linkedOptions(), 'value'));
        $this->assertEquals(['Linked or not', 'Linked to an issue', 'Not linked yet'], array_column($viewModel->linkedOptions(), 'label'));
    }

    #[Test]
    public function it_shows_the_last_line_of_each_request_without_its_markdown(): void
    {
        $fromToby = SupportRequest::factory()->toHandle()->create(['created_at' => now()->subDays(2)]);
        SupportMessage::factory()->create(['support_request_id' => $fromToby->id, 'body' => "**Toby** is _back_\n\n- from Costa Rica"]);
        $answered = SupportRequest::factory()->toHandle()->create(['created_at' => now()->subDay()]);
        SupportMessage::factory()->reply()->create(['support_request_id' => $answered->id, 'body' => '# Fixed', 'created_at' => now()]);

        $viewModel = new SupportQueueViewModel(queue: new SupportQueue);

        $this->assertEquals(['Toby is back from Costa Rica', 'Support: Fixed'], array_column($viewModel->rows(), 'lastLine'));
    }

    #[Test]
    public function it_says_why_the_list_is_empty(): void
    {
        $this->assertSame('Nothing to handle', new SupportQueueViewModel(queue: new SupportQueue)->emptyTitle());
        $this->assertSame('Nothing matches these filters', new SupportQueueViewModel(queue: new SupportQueue(search: 'Stamford'))->emptyTitle());
    }
}
