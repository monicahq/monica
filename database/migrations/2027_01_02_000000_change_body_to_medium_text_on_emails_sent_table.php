<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * A MySQL text column stops at 64 KB, and an email listing a few hundred people is longer.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emails_sent', function (Blueprint $table): void {
            $table->mediumText('body')->nullable()->comment('body of the email, with the links stripped')->change();
        });
    }
};
