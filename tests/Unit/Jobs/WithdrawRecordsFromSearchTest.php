<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Jobs\WithdrawRecordsFromSearch;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class WithdrawRecordsFromSearchTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_reaches_the_queue_only_once_the_transaction_commits(): void
    {
        $toby = Contact::factory()->create(['first_name' => 'Toby']);
        config([
            'scout.driver' => 'database',
            'scout.queue' => ['connection' => 'database', 'queue' => 'default'],
        ]);

        DB::transaction(function () use ($toby): void {
            Contact::withdrawFromSearch(Contact::query()->whereKey($toby->id));

            $this->assertSame(0, DB::table('jobs')->count());
        });

        $payload = json_decode(DB::table('jobs')->sole()->payload, true);
        $this->assertSame(WithdrawRecordsFromSearch::class, $payload['displayName']);
    }
}
