<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\PublishTestimonial;
use App\Actions\ReviseTestimonial;
use App\Enums\TestimonialModerationStatusEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Exceptions\TestimonialIsRefused;
use App\Models\Administrator;
use App\Models\Testimonial;
use App\Models\User;
use App\Notifications\TestimonialRemovalRequested;
use App\Notifications\TestimonialSubmitted;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ReviseTestimonialTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_sends_a_rejected_testimonial_back_to_review(): void
    {
        Queue::fake();
        Notification::fake();
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->rejected()->create(['user_id' => $pam->id, 'version' => 1]);

        $revised = $this->revise($pam, $testimonial, body: 'Now with more about reminders.');

        $this->assertSame($testimonial->id, $revised->id);
        $this->assertSame(TestimonialModerationStatusEnum::Pending, $revised->moderation_status);
        $this->assertSame(TestimonialModerationStatusEnum::Rejected, $revised->resubmitted_from);
        $this->assertNull($revised->rejection_reason);
        $this->assertSame(2, $revised->version);
        $this->assertSame('Now with more about reminders.', $revised->body);
    }

    #[Test]
    public function it_voids_the_approval_of_an_unpublished_testimonial(): void
    {
        Queue::fake();
        Notification::fake();
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->approved()->create(['user_id' => $pam->id]);

        $revised = $this->revise($pam, $testimonial);

        $this->assertSame(TestimonialModerationStatusEnum::Pending, $revised->moderation_status);
        $this->assertSame(TestimonialModerationStatusEnum::Approved, $revised->resubmitted_from);
    }

    #[Test]
    public function it_keeps_the_published_version_for_removal_and_starts_a_new_pending_one(): void
    {
        Queue::fake();
        Notification::fake();
        $jan = User::factory()->create();
        Administrator::factory()->create(['user_id' => $jan->id]);
        $pam = User::factory()->create();
        $published = Testimonial::factory()->published()->create(['user_id' => $pam->id, 'body' => 'Old words.']);

        $revised = $this->revise($pam, $published, body: 'New words.');

        $this->assertNotSame($published->id, $revised->id);
        $this->assertSame('Old words.', $published->fresh()->body);
        $this->assertSame(TestimonialPublicationStatusEnum::RemovalRequested, $published->fresh()->publication_status);
        $this->assertInstanceOf(CarbonImmutable::class, $published->fresh()->consent_revoked_at);
        $this->assertSame(TestimonialModerationStatusEnum::Pending, $revised->moderation_status);
        $this->assertSame(TestimonialPublicationStatusEnum::Unpublished, $revised->publication_status);
        Notification::assertSentTo($jan, TestimonialSubmitted::class);
        Notification::assertSentTo($jan, TestimonialRemovalRequested::class);
    }

    #[Test]
    public function it_cannot_be_published_until_the_earlier_version_is_confirmed_removed(): void
    {
        Queue::fake();
        Notification::fake();
        $pam = User::factory()->create();
        $revised = $this->revise($pam, Testimonial::factory()->published()->create(['user_id' => $pam->id]));
        $revised->update(['moderation_status' => TestimonialModerationStatusEnum::Approved]);
        $jan = User::factory()->create();
        Administrator::factory()->create(['user_id' => $jan->id]);

        $this->expectException(AuthorizationException::class);

        new PublishTestimonial(administrator: $jan, testimonial: $revised, version: $revised->version)->execute();
    }

    #[Test]
    public function it_refuses_while_testimonials_are_switched_off_or_the_testimonial_waits_for_removal(): void
    {
        $pam = User::factory()->create();
        $queued = Testimonial::factory()->removalRequested()->create(['user_id' => $pam->id]);

        try {
            $this->revise($pam, $queued);
            $this->fail('A testimonial waiting for removal was edited.');
        } catch (AuthorizationException) {
            $this->addToAssertionCount(1);
        }

        config(['monica.testimonials_enabled' => false]);
        $pending = Testimonial::factory()->pending()->create(['user_id' => User::factory()->create()->id]);

        $this->expectException(AuthorizationException::class);

        $this->revise($pending->user, $pending);
    }

    #[Test]
    public function it_needs_the_agreement_again(): void
    {
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->rejected()->create(['user_id' => $pam->id]);

        $this->expectException(TestimonialIsRefused::class);

        $this->revise($pam, $testimonial, consent: false);
    }

    #[Test]
    public function it_replaces_the_photo_and_deletes_the_old_one(): void
    {
        Queue::fake();
        Notification::fake();
        Storage::fake('local');
        config(['filesystems.default' => 'local']);
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->pending()->create(['user_id' => $pam->id, 'photo_disk' => 'local']);
        $old = Testimonial::directoryFor($testimonial->uuid).'/old.webp';
        $testimonial->update(['photo_path' => $old]);
        Storage::disk('local')->put($old, 'webp');

        $revised = $this->revise($pam, $testimonial, photo: UploadedFile::fake()->image('new.png', 300, 300));

        Storage::disk('local')->assertMissing($old);
        Storage::disk('local')->assertExists($revised->photo_path);
    }

    #[Test]
    public function it_removes_the_photo_on_request(): void
    {
        Queue::fake();
        Notification::fake();
        Storage::fake('local');
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->pending()->create(['user_id' => $pam->id, 'photo_disk' => 'local']);
        $old = Testimonial::directoryFor($testimonial->uuid).'/old.webp';
        $testimonial->update(['photo_path' => $old]);
        Storage::disk('local')->put($old, 'webp');

        $revised = $this->revise($pam, $testimonial, removePhoto: true);

        $this->assertNull($revised->photo_path);
        Storage::disk('local')->assertMissing($old);
    }

    private function revise(
        User $user,
        Testimonial $testimonial,
        string $body = 'Edited words.',
        ?UploadedFile $photo = null,
        bool $removePhoto = false,
        bool $consent = true,
    ): Testimonial {
        return new ReviseTestimonial(
            user: $user,
            testimonial: $testimonial,
            displayName: 'Pam B.',
            body: $body,
            website: null,
            photo: $photo,
            removePhoto: $removePhoto,
            consent: $consent,
        )->execute();
    }
}
