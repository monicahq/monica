<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\SubmitTestimonial;
use App\Enums\TestimonialEventKindEnum;
use App\Enums\TestimonialModerationStatusEnum;
use App\Enums\TestimonialPublicationStatusEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\TestimonialIsRefused;
use App\Jobs\LogUserAction;
use App\Models\Administrator;
use App\Models\Testimonial;
use App\Models\User;
use App\Notifications\TestimonialSubmitted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SubmitTestimonialTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_creates_a_pending_unpublished_testimonial_and_records_the_agreement(): void
    {
        Queue::fake();
        Notification::fake();
        $pam = User::factory()->create(['first_name' => 'Pam', 'last_name' => 'Beesly']);

        $testimonial = $this->submit($pam, displayName: '  Pam B.  ', body: 'I keep a note on everyone.');

        $this->assertDatabaseHas('testimonials', [
            'id' => $testimonial->id,
            'user_id' => $pam->id,
            'display_name' => 'Pam B.',
            'body' => 'I keep a note on everyone.',
            'moderation_status' => TestimonialModerationStatusEnum::Pending->value,
            'publication_status' => TestimonialPublicationStatusEnum::Unpublished->value,
            'consent_destination' => 'monicahq.com',
            'version' => 1,
        ]);
        $this->assertNotNull($testimonial->consented_at);
        $this->assertSame(TestimonialEventKindEnum::Submitted, $testimonial->events()->first()->kind);
        Queue::assertPushed(LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::TestimonialSubmitted);
    }

    #[Test]
    public function it_emails_every_active_administrator_except_the_author(): void
    {
        Queue::fake();
        Notification::fake();
        $jan = User::factory()->create(['first_name' => 'Jan']);
        $michael = User::factory()->create(['first_name' => 'Michael']);
        $dwight = User::factory()->create(['first_name' => 'Dwight', 'is_active' => false]);
        $pam = User::factory()->create(['first_name' => 'Pam']);

        foreach ([$jan, $michael, $dwight, $pam] as $user) {
            Administrator::factory()->create(['user_id' => $user->id]);
        }

        $this->submit($pam);

        Notification::assertSentTo($jan, TestimonialSubmitted::class);
        Notification::assertSentTo($michael, TestimonialSubmitted::class);
        Notification::assertNotSentTo($dwight, TestimonialSubmitted::class);
        Notification::assertNotSentTo($pam, TestimonialSubmitted::class);
    }

    #[Test]
    public function it_strips_markup_from_the_words(): void
    {
        Queue::fake();
        Notification::fake();

        $testimonial = $this->submit(User::factory()->create(), body: 'Great <script>alert(1)</script>app');

        $this->assertStringNotContainsString('<script>', $testimonial->body);
    }

    #[Test]
    public function it_refuses_without_the_agreement(): void
    {
        $this->expectException(TestimonialIsRefused::class);

        $this->submit(User::factory()->create(), consent: false);
    }

    #[Test]
    public function it_refuses_while_testimonials_are_switched_off(): void
    {
        config(['monica.testimonials_enabled' => false]);

        $this->expectException(TestimonialIsRefused::class);

        $this->submit(User::factory()->create());
    }

    #[Test]
    public function it_refuses_a_body_of_1001_characters_and_accepts_1000(): void
    {
        Queue::fake();
        Notification::fake();
        $this->assertNotNull($this->submit(User::factory()->create(), body: str_repeat('a', 1000)));

        $this->expectException(TestimonialIsRefused::class);

        $this->submit(User::factory()->create(), body: str_repeat('a', 1001));
    }

    #[Test]
    public function it_refuses_a_display_name_of_101_characters(): void
    {
        $this->expectException(TestimonialIsRefused::class);

        $this->submit(User::factory()->create(), displayName: str_repeat('a', 101));
    }

    #[Test]
    public function it_refuses_a_website_that_is_not_http_or_https(): void
    {
        foreach (['javascript:alert(1)', 'ftp://example.com', 'example.com', 'https://'] as $website) {
            try {
                $this->submit(User::factory()->create(), website: $website);
                $this->fail("{$website} was accepted.");
            } catch (TestimonialIsRefused) {
                $this->addToAssertionCount(1);
            }
        }
    }

    #[Test]
    public function it_accepts_an_http_website(): void
    {
        Queue::fake();
        Notification::fake();

        $testimonial = $this->submit(User::factory()->create(), website: 'http://dundermifflin.example/pam');

        $this->assertSame('http://dundermifflin.example/pam', $testimonial->website);
    }

    #[Test]
    public function it_refuses_a_second_live_testimonial_but_not_one_waiting_for_removal(): void
    {
        Queue::fake();
        Notification::fake();
        $pam = User::factory()->create();
        Testimonial::factory()->removalRequested()->create(['user_id' => $pam->id]);

        $this->assertNotNull($this->submit($pam));

        $this->expectException(TestimonialIsRefused::class);

        $this->submit($pam);
    }

    #[Test]
    public function it_stores_the_photo_as_webp_in_a_folder_of_its_own(): void
    {
        Queue::fake();
        Notification::fake();
        Storage::fake();
        config(['filesystems.default' => 'local']);
        Storage::fake('local');

        $testimonial = $this->submit(User::factory()->create(), photo: UploadedFile::fake()->image('pam.jpg', 400, 300));

        $this->assertStringStartsWith("testimonials/{$testimonial->uuid}/", (string) $testimonial->photo_path);
        $this->assertStringEndsWith('.webp', (string) $testimonial->photo_path);
        Storage::disk('local')->assertExists($testimonial->photo_path);
    }

    #[Test]
    public function it_refuses_a_file_that_is_not_an_image_and_saves_nothing(): void
    {
        Queue::fake();
        Notification::fake();
        Storage::fake('local');
        $pam = User::factory()->create();

        try {
            $this->submit($pam, photo: UploadedFile::fake()->createWithContent('pam.jpg', 'not an image'));
            $this->fail('A file that is not an image was accepted.');
        } catch (TestimonialIsRefused) {
            $this->assertDatabaseMissing('testimonials', ['user_id' => $pam->id]);
        }
    }

    private function submit(
        User $user,
        string $displayName = 'Pam B.',
        string $body = 'I keep a note on everyone I care about.',
        ?string $website = null,
        ?UploadedFile $photo = null,
        bool $consent = true,
    ): Testimonial {
        return new SubmitTestimonial(
            user: $user,
            displayName: $displayName,
            body: $body,
            website: $website,
            photo: $photo,
            consent: $consent,
        )->execute();
    }
}
