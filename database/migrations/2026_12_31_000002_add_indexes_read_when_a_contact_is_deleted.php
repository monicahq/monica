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
        Schema::table('contacts', function (Blueprint $table): void {
            $table->index('display_name_representation_id');
        });

        Schema::table('contact_slug_reservations', function (Blueprint $table): void {
            $table->index('contact_id');
        });

        Schema::table('relationships', function (Blueprint $table): void {
            $table->index('contact_a_id');
            $table->index('contact_b_id');
        });
    }
};
