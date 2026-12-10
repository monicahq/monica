<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('integration_calls')->update(['protocol' => 'mcp']);

        DB::table('integration_calls')
            ->where('connection_type', 'oauth_client')
            ->update([
                'client_id' => DB::raw('connection_id'),
                'client_name' => DB::raw('connection_name'),
                'connection_id' => null,
            ]);

        Schema::table('integration_calls', function (Blueprint $table): void {
            $table->string('protocol', 16)->comment('mcp, rest or dav, see IntegrationProtocolEnum')->change();
        });
    }
};
