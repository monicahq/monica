<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\Testimonial;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonial_events', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->foreignIdFor(Testimonial::class)->comment('testimonial it happened to')->constrained()->cascadeOnDelete();
            $table->string('kind')->comment('a TestimonialEventKindEnum value');
            $table->string('actor_name')->nullable()->comment('name of the administrator at the time, null for the author');
            $table->timestamp('created_at')->comment('when it happened');
        });
    }
};
