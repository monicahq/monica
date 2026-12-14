<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table): void {
            $table->id()->comment('primary key');
            $table->uuid()->unique()->comment('unguessable identifier used in URLs');
            $table->foreignIdFor(User::class)->nullable()->comment('author, null once their account is deleted')->constrained()->nullOnDelete();
            $table->string('display_name', 100)->comment('the only name ever shown with the testimonial');
            $table->text('body')->comment('plain text written by the author');
            $table->string('website', 2048)->nullable()->comment('http or https address the author chose to show');
            $table->string('photo_disk')->nullable()->comment('disk holding the photo');
            $table->string('photo_path')->nullable()->comment('path of the photo, built by the model');
            $table->string('moderation_status')->comment('a TestimonialModerationStatusEnum value');
            $table->string('publication_status')->comment('a TestimonialPublicationStatusEnum value');
            $table->string('resubmitted_from')->nullable()->comment('moderation status the row was in when its author edited it');
            $table->text('rejection_reason')->nullable()->comment('reason shown to the author');
            $table->unsignedInteger('version')->default(1)->comment('raised by every edit, so a decision covers the version read');
            $table->string('consent_destination')->comment('website the author agreed to be published on');
            $table->timestamp('submitted_at')->comment('when this version was submitted');
            $table->timestamp('consented_at')->comment('when the author agreed to publish this version');
            $table->timestamp('consent_revoked_at')->nullable()->comment('when the author took the agreement back');
            $table->timestamp('approved_at')->nullable()->comment('when an administrator last approved it');
            $table->timestamp('rejected_at')->nullable()->comment('when an administrator last rejected it');
            $table->timestamp('published_at')->nullable()->comment('when an administrator marked it published');
            $table->timestamp('withdrawn_at')->nullable()->comment('when the author withdrew it');
            $table->timestamp('author_deleted_at')->nullable()->comment('when the account of the author was deleted');
            $table->timestamps();

            $table->index(['moderation_status', 'publication_status', 'submitted_at'], 'testimonials_review_queue_index');
        });
    }
};
