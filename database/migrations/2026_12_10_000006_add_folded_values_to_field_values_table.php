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
        Schema::table('field_values', function (Blueprint $table): void {
            $table->text('value_folded')->nullable()->after('value_json')->comment('the text value in lower case, so every database compares it without regard to case');
            $table->json('value_parts_folded')->nullable()->after('value_folded')->comment('each part of an address in lower case, for the same reason');
        });
    }
};
