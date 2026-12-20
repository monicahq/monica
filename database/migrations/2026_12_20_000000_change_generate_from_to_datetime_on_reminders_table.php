<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * A MySQL timestamp stops at 2038, and the next deadline of a rule can lie centuries ahead.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reminders', function (Blueprint $table): void {
            $table->dateTime('generate_from')->nullable()->comment('instant the rolling window reaches the first deadline not yet written, which is when the nightly pass next has work for this rule; null when no deadline is left to write')->change();
        });
    }
};
