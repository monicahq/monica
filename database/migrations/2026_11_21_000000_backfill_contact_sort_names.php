<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Actions\RebuildOrderingKeys;
use App\Models\Account;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Account::query()->chunkById(100, function ($accounts): void {
            foreach ($accounts as $account) {
                DB::transaction(fn () => new RebuildOrderingKeys(account: $account, locale: $account->locale())->execute());
            }
        });
    }
};
