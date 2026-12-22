<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TestimonialControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_submits_a_testimonial(): void
    {
        Queue::fake();
        Notification::fake();
        $pam = User::factory()->create();
        Sanctum::actingAs($pam);

        $response = $this->json('POST', '/api/v1/testimonial', ['display_name' => 'Pam B.', 'body' => 'I keep a note on everyone.', 'consent' => true]);

        $response->assertCreated();
        $response->assertJsonStructure(['data' => ['type', 'id', 'attributes' => ['display_name', 'body', 'moderation_status', 'publication_status', 'version', 'consent_destination', 'consented_at']]]);
        $response->assertJsonPath('data.attributes.moderation_status', 'pending');
        $response->assertJsonPath('data.attributes.consent_destination', 'monicahq.com');
        $this->assertArrayNotHasKey('author', $response->json('data.attributes'));
    }

    #[Test]
    public function it_refuses_a_submission_without_the_agreement_or_with_a_bad_website(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('POST', '/api/v1/testimonial', ['display_name' => 'Pam B.', 'body' => 'Words'])->assertUnprocessable()->assertJsonValidationErrors('consent');
        $this->json('POST', '/api/v1/testimonial', ['display_name' => 'Pam B.', 'body' => 'Words', 'consent' => true, 'website' => 'ftp://example.com'])->assertUnprocessable()->assertJsonValidationErrors('website');
    }

    #[Test]
    public function it_refuses_a_submission_while_testimonials_are_switched_off(): void
    {
        config(['monica.testimonials_enabled' => false]);
        Sanctum::actingAs(User::factory()->create());

        $this->json('POST', '/api/v1/testimonial', ['display_name' => 'Pam B.', 'body' => 'Words', 'consent' => true])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('testimonial');
    }

    #[Test]
    public function it_shows_the_testimonial_of_the_user_and_nobody_elses(): void
    {
        $pam = User::factory()->create();
        Testimonial::factory()->pending()->create(['user_id' => $pam->id, 'body' => 'Mine.']);
        Testimonial::factory()->pending()->create(['body' => 'Not mine.']);
        Sanctum::actingAs($pam);

        $this->json('GET', '/api/v1/testimonial')->assertOk()->assertJsonPath('data.attributes.body', 'Mine.');
    }

    #[Test]
    public function it_answers_not_found_when_the_user_wrote_none(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', '/api/v1/testimonial')->assertNotFound();
        $this->json('DELETE', '/api/v1/testimonial')->assertNotFound();
    }

    #[Test]
    public function it_revises_a_rejected_testimonial(): void
    {
        Queue::fake();
        Notification::fake();
        $pam = User::factory()->create();
        Testimonial::factory()->rejected()->create(['user_id' => $pam->id]);
        Sanctum::actingAs($pam);

        $response = $this->json('POST', '/api/v1/testimonial/revisions', ['display_name' => 'Pam B.', 'body' => 'More words.', 'consent' => true]);

        $response->assertOk();
        $response->assertJsonPath('data.attributes.moderation_status', 'pending');
        $response->assertJsonPath('data.attributes.version', 2);
    }

    #[Test]
    public function it_refuses_a_revision_of_a_testimonial_waiting_for_removal(): void
    {
        $pam = User::factory()->create();
        Testimonial::factory()->removalRequested()->create(['user_id' => $pam->id]);
        Sanctum::actingAs($pam);

        $this->json('POST', '/api/v1/testimonial/revisions', ['display_name' => 'Pam B.', 'body' => 'More words.', 'consent' => true])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('testimonial');
    }

    #[Test]
    public function it_refuses_a_second_withdrawal_while_removal_is_pending(): void
    {
        Queue::fake();
        $author = User::factory()->create();
        $testimonial = Testimonial::factory()->published()->create(['user_id' => $author->id]);
        Sanctum::actingAs($author);

        $this->json('DELETE', '/api/v1/testimonial')->assertNoContent();
        $this->json('DELETE', '/api/v1/testimonial')->assertUnprocessable()->assertJsonValidationErrors('testimonial');
        $this->assertTrue($testimonial->refresh()->isInTheRemovalQueue());
    }

    #[Test]
    public function it_withdraws_a_testimonial(): void
    {
        Queue::fake();
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->pending()->create(['user_id' => $pam->id]);
        Sanctum::actingAs($pam);

        $this->json('DELETE', '/api/v1/testimonial')->assertNoContent();

        $this->assertModelMissing($testimonial);
    }

    #[Test]
    public function it_gives_the_user_the_photo_of_their_own_testimonial(): void
    {
        Storage::fake('local');
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->pending()->create(['user_id' => $pam->id, 'photo_disk' => 'local', 'photo_path' => 'testimonials/x/p.webp']);
        Storage::disk('local')->put($testimonial->photo_path, 'webp');
        Sanctum::actingAs($pam);

        $this->json('GET', '/api/v1/testimonial/photo')->assertOk();
    }
}
