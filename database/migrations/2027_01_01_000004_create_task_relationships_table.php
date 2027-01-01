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
        Schema::create('task_relationships', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->uuid()->unique()->comment('identifier used wherever the relationship is addressed from outside');
            $table->foreignIdFor(Task::class)->comment('first task: the one that blocks, or the one with the smaller id when they are only related')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Task::class, 'related_task_id')->comment('second task')->constrained()->cascadeOnDelete();
            $table->string('type', 32)->comment('what links them, a TaskRelationshipTypeEnum value: relates_to or blocks');
            $table->foreignIdFor(User::class, 'created_by_user_id')->nullable()->comment('who related them')->constrained()->nullOnDelete();
            $table->timestamps();

            $table->unique(['task_id', 'related_task_id', 'type']);
            $table->index(['related_task_id', 'type', 'task_id']);
        });
    }
};
