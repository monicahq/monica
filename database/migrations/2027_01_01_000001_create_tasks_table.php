<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\Account;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->uuid()->unique()->comment('identifier used wherever the task is addressed from outside');
            $table->foreignIdFor(Account::class)->comment('account the task belongs to')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Vault::class)->comment('vault the task lives in')->constrained()->cascadeOnDelete();
            $table->string('title')->comment('what has to be done');
            $table->longText('description')->nullable()->comment('more about it, as Markdown');
            $table->string('status', 32)->default('pending')->comment('where it stands, a TaskStatusEnum value');
            $table->date('due_date')->nullable()->comment('day it should be done by, null when there is none');
            $table->foreignIdFor(User::class, 'created_by_user_id')->nullable()->comment('who created it, null when a reminder did or once that person is deleted')->constrained()->nullOnDelete();
            $table->foreignIdFor(User::class, 'completed_by_user_id')->nullable()->comment('who completed it')->constrained()->nullOnDelete();
            $table->timestamp('completed_at')->nullable()->comment('when it was completed, null unless it is');
            $table->foreignIdFor(User::class, 'cancelled_by_user_id')->nullable()->comment('who cancelled it')->constrained()->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable()->comment('when it was cancelled, null unless it is');
            $table->boolean('is_sensitive')->default(false)->comment('whether a reminder reading a sensitive date created it, which hides it from whoever cannot read sensitive fields');
            $table->timestamps();

            $table->index(['vault_id', 'status', 'due_date']);
            $table->index(['vault_id', 'completed_at']);
        });
    }
};
