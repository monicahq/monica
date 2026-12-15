<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_issue_links', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->uuid()->unique()->comment('unguessable identifier used in URLs');
            $table->foreignIdFor(SupportRequest::class)->comment('request that waits on the issue')->constrained()->cascadeOnDelete();
            $table->string('owner', 100)->comment('GitHub owner of the repository, as typed');
            $table->string('repository', 100)->comment('GitHub repository, as typed');
            $table->unsignedInteger('number')->comment('number of the issue or pull request');
            $table->foreignIdFor(User::class)->nullable()->comment('administrator who linked it')->constrained()->nullOnDelete();
            $table->string('user_name')->comment('name of that administrator at the time, kept if the user goes');
            $table->timestamp('unlinked_at')->nullable()->comment('when it was unlinked, empty while it is linked');
            $table->foreignIdFor(User::class, 'unlinked_by_user_id')->nullable()->comment('administrator who unlinked it')->constrained()->nullOnDelete();
            $table->string('unlinked_by_name')->nullable()->comment('name of that administrator at the time, kept if the user goes');
            $table->timestamps();

            $table->index(['support_request_id', 'unlinked_at']);
        });
    }
};
