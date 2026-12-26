<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Models\ShareLink;
use App\Models\ShareLinkVisit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

final class ShareLinkVisitTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    #[TestWith([null])]
    #[TestWith([''])]
    #[TestWith([0])]
    #[TestWith(['0'])]
    #[TestWith([-1])]
    #[TestWith(['1.5'])]
    #[TestWith(['7 days'])]
    #[TestWith(['1e2'])]
    #[TestWith([true])]
    #[TestWith([PHP_INT_MAX])]
    #[TestWith(['999999999999999999999999999999'])]
    public function it_keeps_every_visit_when_retention_is_disabled_or_cannot_be_applied(mixed $retention): void
    {
        config(['monica.share_link_visit_retention_in_days' => $retention]);
        $link = ShareLink::factory()->create();

        $tenYearsAgo = ShareLinkVisit::factory()->for($link)->create(['viewed_at' => now()->subYears(10)]);

        $this->artisan('model:prune', ['--model' => [ShareLinkVisit::class]])->assertSuccessful();

        $this->assertModelExists($tenYearsAgo);
    }

    #[Test]
    public function it_prunes_the_visits_older_than_the_retention_and_keeps_the_count_of_the_link(): void
    {
        $this->freezeSecond();
        config(['monica.share_link_visit_retention_in_days' => '090']);
        $link = ShareLink::factory()->create(['view_count' => 3]);

        $old = ShareLinkVisit::factory()->for($link)->create(['viewed_at' => now()->subDays(90)->subSecond()]);
        $cutoff = ShareLinkVisit::factory()->for($link)->create(['viewed_at' => now()->subDays(90)]);
        $recent = ShareLinkVisit::factory()->for($link)->create(['viewed_at' => now()->subDays(89)]);

        $this->artisan('model:prune', ['--model' => [ShareLinkVisit::class]])->assertSuccessful();

        $this->assertModelMissing($old);
        $this->assertModelExists($cutoff);
        $this->assertModelExists($recent);
        $this->assertSame(3, $link->refresh()->view_count);
    }
}
