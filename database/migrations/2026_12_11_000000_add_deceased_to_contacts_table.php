<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\Reminder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table): void {
            $table->boolean('is_deceased')->default(false)->after('is_archived')->comment('whether the person has died, which is independent of archiving and of any life event');
            $table->date('deceased_on')->nullable()->after('is_deceased')->comment('date of death as far as it is known, carrying a placeholder year when only the day and month are, null when unknown');
            $table->string('deceased_date_precision', 16)->nullable()->after('deceased_on')->comment('how much of the date of death is known, a DatePrecisionEnum value (day, month or year), null when the date is unknown');
            $table->boolean('deceased_year_is_unknown')->default(false)->after('deceased_date_precision')->comment('whether the day and month of death are known but not the year');
            $table->foreignIdFor(Reminder::class, 'remembrance_reminder_id')->nullable()->after('deceased_year_is_unknown')->comment('yearly reminder on the anniversary of the death, made when the contact was marked as deceased, so a later change of date moves it')->constrained()->nullOnDelete();
            $table->index(['vault_id', 'is_deceased']);
        });
    }
};
