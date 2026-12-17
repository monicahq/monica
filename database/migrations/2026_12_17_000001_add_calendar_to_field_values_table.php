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
            $table->string('calendar_system', 32)->default('gregorian')->after('month_is_unknown')->comment('the calendar a recurring date is written in; for any other than gregorian the calendar parts are the truth and value_date only their Gregorian equivalent');
            $table->integer('calendar_year')->nullable()->after('calendar_system')->comment('the year in that calendar, null when unknown or for a gregorian value');
            $table->unsignedTinyInteger('calendar_month')->nullable()->after('calendar_year')->comment('the ordinal of the month among the ordinary months of the year, null when unknown or for a gregorian value');
            $table->unsignedTinyInteger('calendar_day')->nullable()->after('calendar_month')->comment('the day of the month, null when unknown or for a gregorian value');
            $table->boolean('calendar_is_leap_month')->default(false)->after('calendar_day')->comment('whether the month is the intercalary one doubling calendar_month');

            $table->index('calendar_system');
        });
    }
};
