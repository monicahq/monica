<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\Reminder;
use App\Models\Task;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_generations', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->foreignIdFor(Reminder::class)->comment('reminder that created the task')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Task::class)->nullable()->index()->comment('task it created, null once that task is deleted, so the day is never done twice')->constrained()->nullOnDelete();
            $table->date('local_date')->comment('day of the reminder the task was created for');
            $table->timestamps();

            $table->unique(['reminder_id', 'local_date']);
        });
    }
};
