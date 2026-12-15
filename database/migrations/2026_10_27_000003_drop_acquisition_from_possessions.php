<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('possessions', function (Blueprint $table): void {
            $table->dropForeign(['acquired_from_contact_id']);
        });

        Schema::table('possessions', function (Blueprint $table): void {
            $table->dropColumn(['acquisition', 'acquired_from_contact_id', 'acquired_on']);
        });
    }
};
