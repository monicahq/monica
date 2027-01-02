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
        Schema::table('administrator_logs', function (Blueprint $table): void {
            $table->uuid('event_id')->nullable()->unique()->after('id')->comment('identifier of the action event, so a queue retry of the job that records it finds the row it already wrote');
        });
    }

    public function down(): void
    {
        Schema::table('administrator_logs', function (Blueprint $table): void {
            $table->dropUnique(['event_id']);
        });

        Schema::table('administrator_logs', function (Blueprint $table): void {
            $table->dropColumn('event_id');
        });
    }
};
