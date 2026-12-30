<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Jobs\PurgeDeletedVaults;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

final class PurgeDeletedVaultsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_removes_only_the_vaults_deleted_longer_ago_than_the_retention_period(): void
    {
        $this->freezeSecond();
        $stamford = Vault::factory()->create(['deleted_at' => now()->subDays(30)]);
        $utica = Vault::factory()->create(['deleted_at' => now()->subDays(30)->addSecond()]);
        $scranton = Vault::factory()->create(['created_at' => now()->subYear()]);

        new PurgeDeletedVaults()->handle();

        $this->assertModelMissing($stamford);
        $this->assertSoftDeleted($utica);
        $this->assertNotSoftDeleted($scranton);
    }

    #[Test]
    public function it_reports_a_vault_that_fails_and_removes_the_others(): void
    {
        Exceptions::fake();
        $stamford = Vault::factory()->create(['deleted_at' => now()->subDays(31)]);
        $utica = Vault::factory()->create(['deleted_at' => now()->subDays(31)]);
        Vault::forceDeleting(function (Vault $vault) use ($stamford): void {
            if ($vault->is($stamford)) {
                throw new RuntimeException('The branch refuses to close.');
            }
        });

        new PurgeDeletedVaults()->handle();

        Exceptions::assertReported(RuntimeException::class);
        $this->assertSoftDeleted($stamford);
        $this->assertModelMissing($utica);
    }
}
