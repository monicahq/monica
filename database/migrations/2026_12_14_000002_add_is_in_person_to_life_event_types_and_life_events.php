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
    private const array IN_PERSON = [
        'meal',
        'restaurant',
        'visit',
        'time_together',
        'concert',
        'cinema',
        'trip',
        'holiday',
        'hike',
        'excursion',
    ];

    private const array REMOTE = [
        'call',
        'message',
    ];

    public function up(): void
    {
        Schema::table('life_event_types', function (Blueprint $table): void {
            $table->boolean('is_in_person')->nullable()->after('updates_last_in_touch')->comment('whether its life events usually happen in person: true yes, false remotely, null it depends; the answer suggested when recording');
        });

        Schema::table('life_events', function (Blueprint $table): void {
            $table->boolean('is_in_person')->nullable()->after('user_was_there')->comment('whether the user met the participants in person: true yes, false no, null unspecified');
        });

        DB::table('life_event_types')
            ->where('is_system', true)
            ->whereIn('key', self::IN_PERSON)
            ->update(['is_in_person' => true]);

        DB::table('life_event_types')
            ->where('is_system', true)
            ->whereIn('key', self::REMOTE)
            ->update(['is_in_person' => false]);
    }
};
