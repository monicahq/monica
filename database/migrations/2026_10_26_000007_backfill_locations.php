<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Actions\CreateDefaultLocations;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        User::query()
            ->whereDoesntHave('account.locations')
            ->chunkById(200, function ($users): void {
                foreach ($users as $user) {
                    new CreateDefaultLocations(user: $user)->execute();
                }
            });
    }
};
