<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Jobs\RecordVaultVisit;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RecordVaultVisitTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_takes_the_moment_the_vault_was_opened_rather_than_the_moment_the_queue_got_to_it(): void
    {
        $vault = Vault::factory()->create(['last_visited_at' => null]);
        $openedAt = now()->subMinutes(5);

        new RecordVaultVisit(vault: $vault, visitedAt: $openedAt)->handle();

        $vault->refresh();

        $this->assertEqualsWithDelta($openedAt->timestamp, $vault->last_visited_at->timestamp, 2);
    }

    #[Test]
    public function it_leaves_the_moment_the_vault_was_edited_alone(): void
    {
        $vault = Vault::factory()->create(['last_visited_at' => null]);
        $editedAt = now()->subWeek();

        Vault::withoutTimestamps(fn () => $vault->forceFill(['updated_at' => $editedAt])->saveQuietly());

        new RecordVaultVisit(vault: $vault)->handle();

        $vault->refresh();

        $this->assertEqualsWithDelta($editedAt->timestamp, $vault->updated_at->timestamp, 2);
    }
}
