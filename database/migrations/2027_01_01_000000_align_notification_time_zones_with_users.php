<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('notification_preferences')
            ->join('users', 'users.account_id', '=', 'notification_preferences.account_id')
            ->whereColumn('users.timezone', '!=', 'notification_preferences.timezone')
            ->select(['notification_preferences.id', 'users.timezone'])
            ->chunkById(200, function (Collection $preferences): void {
                foreach ($preferences as $preference) {
                    DB::table('notification_preferences')
                        ->where('id', $preference->id)
                        ->update(['timezone' => $preference->timezone]);
                }
            }, 'notification_preferences.id', 'id');
    }
};
