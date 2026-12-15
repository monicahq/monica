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
            $table->date('last_seen_from')->nullable()->after('last_interaction_at')->comment('earliest possible day of the latest in-person meeting with the user, null when unknown');
            $table->date('last_seen_to')->nullable()->after('last_seen_from')->comment('latest possible day of the latest in-person meeting with the user, null when unknown');
            $table->unsignedBigInteger('last_seen_life_event_id')->nullable()->after('last_seen_to')->comment('the life event the Last seen link points to, with no foreign key: a missing row reads as no link');
        });
    }
};
