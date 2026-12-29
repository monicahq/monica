<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Migrations;

use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RestartRetentionOfDeletedVaultsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_starts_the_retention_period_of_deleted_vaults_now_and_leaves_the_others_alone(): void
    {
        $this->freezeSecond();
        $stamford = Vault::factory()->create(['deleted_at' => now()->subYear()]);
        $scranton = Vault::factory()->create();

        $migration = require database_path('migrations/2026_12_29_000000_restart_retention_of_deleted_vaults.php');
        $migration->up();

        $this->assertEquals(now(), $stamford->refresh()->deleted_at);
        $this->assertNull($scranton->refresh()->deleted_at);
    }
}
