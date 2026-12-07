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
        Schema::create('support_reply_drafts', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->uuid()->unique()->comment('unguessable identifier the API answers with');
            $table->foreignIdFor(SupportRequest::class)->unique()->comment('request the reply is prepared for, one draft at most')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'author_user_id')->nullable()->comment('administrator who saved it last')->constrained()->nullOnDelete();
            $table->string('author_name')->comment('name of that administrator at the time, kept if the user goes');
            $table->text('body')->comment('the reply being prepared, in Markdown');
            $table->timestamps();
        });
    }
};
