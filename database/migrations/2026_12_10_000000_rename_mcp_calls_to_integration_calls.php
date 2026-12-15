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
        Schema::rename('mcp_calls', 'integration_calls');

        Schema::table('integration_calls', function (Blueprint $table): void {
            $table->renameColumn('tool', 'operation_name');
        });

        Schema::table('integration_calls', function (Blueprint $table): void {
            $table->renameColumn('json_rpc_id', 'external_request_id');
        });
    }
};
