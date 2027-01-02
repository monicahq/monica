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
        Schema::create('task_links', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->uuid()->unique()->comment('identifier used wherever the link is addressed from outside');
            $table->foreignIdFor(Task::class)->comment('task the link belongs to')->constrained()->cascadeOnDelete();
            $table->string('linkable_type')->comment('class of the record the task concerns, one of TaskLinkKindEnum');
            $table->unsignedBigInteger('linkable_id')->comment('id of that record, without a foreign key since it points at several tables');
            $table->foreignIdFor(User::class, 'created_by_user_id')->nullable()->comment('who linked it, null when a reminder did')->constrained()->nullOnDelete();
            $table->timestamps();

            $table->unique(['task_id', 'linkable_type', 'linkable_id']);
            $table->index(['linkable_type', 'linkable_id']);
        });
    }
};
