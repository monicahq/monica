<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\File;
use App\Models\Possession;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('possession_file', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->foreignIdFor(Possession::class)->comment('possession the photo belongs to')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(File::class)->comment('the photo, same account and vault, counted once by this row')->constrained()->cascadeOnDelete();
            $table->boolean('is_main')->default(false)->comment('whether it is the photo shown large, true for exactly one photo of a possession holding any');
            $table->timestamps();

            $table->unique(['possession_id', 'file_id'], 'possession_file_unique');
        });
    }
};
