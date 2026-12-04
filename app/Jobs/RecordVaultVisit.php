<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

/**
 * Note that a vault has just been opened, which is what puts it first on the list and marks it as
 * the one you were last in. Opening a vault is a read, so this writes the one column with a plain
 * query rather than through the model, which would bump `updated_at`.
 */
class RecordVaultVisit implements ShouldQueue
{
    use Queueable;

    private CarbonImmutable $visitedAt;

    public function __construct(
        public Vault $vault,
        ?CarbonImmutable $visitedAt = null,
    ) {
        $this->visitedAt = $visitedAt ?? CarbonImmutable::now();
    }

    public function handle(): void
    {
        DB::table('vaults')
            ->where('id', $this->vault->id)
            ->update(['last_visited_at' => $this->visitedAt]);
    }
}
