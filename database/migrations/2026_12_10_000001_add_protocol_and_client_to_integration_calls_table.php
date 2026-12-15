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
        Schema::table('integration_calls', function (Blueprint $table): void {
            $table->string('protocol', 16)->nullable()->after('user_id')->comment('mcp, rest or dav, see IntegrationProtocolEnum');
            $table->string('client_id')->nullable()->after('connection_name')->comment('Passport client id of an OAuth connection, kept apart from the connection it signed in');
            $table->string('client_name')->nullable()->after('client_id')->comment('name of the OAuth client when the request was made');
            $table->string('http_method', 16)->nullable()->after('result')->comment('HTTP method of a REST request');
            $table->unsignedSmallInteger('http_status')->nullable()->after('http_method')->comment('HTTP status a REST request was answered with');
            $table->string('connection_id')->nullable()->comment('Sanctum token id or OAuth connection id, null when only the OAuth client is known; no foreign key so the row outlives a revocation')->change();
            $table->string('operation_name')->comment('MCP tool name such as get-contact, or REST route name such as api.v1.contacts.show')->change();
            $table->string('external_request_id')->nullable()->comment('identifier the protocol carries, the JSON-RPC id for MCP')->change();
            $table->text('response')->nullable()->comment('no longer written; kept for the MCP history API, which still returns the field')->change();

            $table->index(['account_id', 'protocol']);
            $table->index(['account_id', 'client_id']);
            $table->index(['subject_type', 'subject_id']);
        });
    }
};
