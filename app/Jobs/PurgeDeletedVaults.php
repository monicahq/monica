<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use App\Actions\DestroyDeletedVault;
use App\Models\Vault;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

/**
 * Remove for good every vault deleted longer ago than the retention period of the trash. Once a day is
 * enough, before the orphaned files are swept, so the files let go of start their own grace period. A
 * vault that fails is reported without stopping the others.
 */
class PurgeDeletedVaults implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $cutoff = now()->subDays((int) config('monica.trash_retention_in_days'));

        Vault::onlyTrashed()
            ->where('deleted_at', '<=', $cutoff)
            ->lazyById(100)
            ->each(function (Vault $vault): void {
                try {
                    new DestroyDeletedVault(vault: $vault)->execute();
                } catch (Throwable $exception) {
                    report($exception);
                }
            });
    }
}
