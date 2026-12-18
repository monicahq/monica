<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\Account;
use App\Models\FieldValue;
use App\Models\Vault;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recurring_date_occurrences', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->foreignIdFor(Account::class)->comment('account of the value')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Vault::class)->comment('vault of the value, so a filter needs no join to stay inside it')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(FieldValue::class)->comment('recurring date written in another calendar that falls on this day')->constrained()->cascadeOnDelete();
            $table->date('occurs_on')->comment('one Gregorian day the date falls on, from the first day of the month of yesterday to 400 days ahead');

            $table->index(['vault_id', 'occurs_on']);
            $table->unique(['field_value_id', 'occurs_on']);
        });
    }
};
