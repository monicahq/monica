<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('group_files', function (Blueprint $table): void {
            $table->softDeletes()->after('updated_at');
            $table->string('deleted_with_type')->nullable()->after('deleted_at')->comment('class of the record this one was deleted with, so restoring that record brings this one back');
            $table->unsignedBigInteger('deleted_with_id')->nullable()->after('deleted_with_type')->comment('record this one was deleted with; a morph, so no foreign key');

            $table->index(['deleted_with_type', 'deleted_with_id']);
        });
    }
};
