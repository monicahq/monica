<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Jobs\SendRecordsToSearch;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SendRecordsToSearchTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_reaches_the_queue_only_once_the_transaction_commits(): void
    {
        $pam = Contact::factory()->create(['first_name' => 'Pam']);
        config([
            'scout.driver' => 'database',
            'scout.queue' => ['connection' => 'database', 'queue' => 'default'],
        ]);

        DB::transaction(function () use ($pam): void {
            Contact::sendToSearch(Contact::query()->whereKey($pam->id));

            $this->assertSame(0, DB::table('jobs')->count());
        });

        $job = DB::table('jobs')->sole();
        $payload = json_decode($job->payload, true);
        $this->assertSame('default', $job->queue);
        $this->assertSame(SendRecordsToSearch::class, $payload['displayName']);
    }

    #[Test]
    public function it_may_be_attempted_again_when_the_queue_delivers_it_twice(): void
    {
        $pam = Contact::factory()->create(['first_name' => 'Pam']);

        $job = new SendRecordsToSearch(Contact::query()->whereKey($pam->id)->get());

        $this->assertGreaterThan(1, $job->tries);
    }
}
