<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_assignments', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->foreignIdFor(Task::class)->comment('task to be done')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class)->comment('person expected to do it')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'assigned_by_user_id')->nullable()->comment('who assigned them, null when a reminder did')->constrained()->nullOnDelete();
            $table->timestamps();

            $table->unique(['task_id', 'user_id']);
            $table->index(['user_id', 'task_id']);
        });
    }
};
