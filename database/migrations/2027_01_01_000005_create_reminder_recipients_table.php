<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\Reminder;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminder_recipients', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->foreignIdFor(Reminder::class)->comment('reminder about a task')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class)->comment('person it is sent to, whether or not the task is assigned to them')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['reminder_id', 'user_id']);
        });
    }
};
