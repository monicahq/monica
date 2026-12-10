<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\Contact;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_rhythms', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->foreignIdFor(Contact::class)->unique()->comment('contact the user wants to keep in touch with, at most one rhythm each')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('interval_count')->comment('how many units pass between two suggested moments');
            $table->string('interval_unit', 16)->comment('day, week, month or year');
            $table->date('started_on')->comment('the day keep in touch was turned on, counted from while the contact has no last in touch');
            $table->date('snoozed_until')->nullable()->comment('the day the suggestion comes back, null when it is not snoozed');
            $table->timestamps();
        });
    }
};
