<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Admin;

use App\Models\Administrator;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TestimonialControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_pending_testimonials_and_their_count(): void
    {
        Testimonial::factory()->pending()->create(['display_name' => 'Pam B.', 'body' => 'I keep a note on everyone.']);
        Testimonial::factory()->approved()->create(['display_name' => 'Hidden here']);

        $this->actingAs($this->administrator())
            ->get(route('admin.testimonials.index'))
            ->assertOk()
            ->assertSee('I keep a note on everyone.')
            ->assertDontSee('Hidden here')
            ->assertSee('Approving does not publish');
    }

    #[Test]
    public function it_lists_removal_requests_with_their_warning(): void
    {
        Testimonial::factory()->authorDeleted()->create(['display_name' => 'Priya N.']);

        $this->actingAs($this->administrator())
            ->get(route('admin.testimonials.index', ['view' => 'removals']))
            ->assertOk()
            ->assertSee('Priya N.')
            ->assertSee('Account deleted')
            ->assertSee('still on monicahq.com');
    }

    #[Test]
    public function it_shows_the_review_screen_with_the_decision_but_no_way_to_edit_the_words(): void
    {
        $testimonial = Testimonial::factory()->pending()->create(['display_name' => 'Pam B.', 'body' => 'I keep a note on everyone.']);

        $this->actingAs($this->administrator())
            ->get(route('admin.testimonials.show', $testimonial))
            ->assertOk()
            ->assertSee('Approve testimonial')
            ->assertSee('Reject testimonial')
            ->assertDontSee('name="body"', escape: false);
    }

    #[Test]
    public function it_escapes_the_words_of_a_testimonial(): void
    {
        $testimonial = Testimonial::factory()->pending()->create(['body' => '<img src=x onerror=alert(1)>']);

        $this->actingAs($this->administrator())
            ->get(route('admin.testimonials.show', $testimonial))
            ->assertDontSee('<img src=x', escape: false);
    }

    #[Test]
    public function it_shows_the_block_for_the_website_of_an_approved_testimonial_without_the_email_of_its_author(): void
    {
        $pam = User::factory()->create(['email' => 'pam-secret@dundermifflin.test']);
        $testimonial = Testimonial::factory()->approved()->create(['user_id' => $pam->id, 'display_name' => 'Pam B.']);

        $response = $this->actingAs($this->administrator())->get(route('admin.testimonials.show', $testimonial));

        $response->assertOk()->assertSee('For the website')->assertSee('Mark as published');
        $this->assertSame(1, substr_count($response->getContent(), 'pam-secret@dundermifflin.test'));
    }

    #[Test]
    public function it_approves_and_redirects(): void
    {
        Queue::fake();
        Notification::fake();
        $testimonial = Testimonial::factory()->pending()->create();

        $this->actingAs($this->administrator())
            ->post(route('admin.testimonials.approval.create', $testimonial), ['version' => 1])
            ->assertRedirect(route('admin.testimonials.show', ['testimonial' => $testimonial->uuid, 'view' => 'approved']))
            ->assertSessionHas('status');

        $this->assertSame('approved', $testimonial->fresh()->moderation_status->value);
    }

    #[Test]
    public function it_refuses_a_stale_version_as_an_error_on_the_screen(): void
    {
        $testimonial = Testimonial::factory()->pending()->create(['version' => 2]);

        $this->actingAs($this->administrator())
            ->post(route('admin.testimonials.approval.create', $testimonial), ['version' => 1])
            ->assertSessionHasErrors('testimonial');

        $this->assertSame('pending', $testimonial->fresh()->moderation_status->value);
    }

    #[Test]
    public function it_refuses_a_rejection_without_a_reason(): void
    {
        $testimonial = Testimonial::factory()->pending()->create();

        $this->actingAs($this->administrator())
            ->post(route('admin.testimonials.rejection.create', $testimonial), ['version' => 1])
            ->assertSessionHasErrors('reason');
    }

    #[Test]
    public function it_rejects_with_a_reason(): void
    {
        Queue::fake();
        Notification::fake();
        $testimonial = Testimonial::factory()->pending()->create();

        $this->actingAs($this->administrator())
            ->post(route('admin.testimonials.rejection.create', $testimonial), ['version' => 1, 'reason' => 'Too short.'])
            ->assertRedirect(route('admin.testimonials.show', ['testimonial' => $testimonial->uuid, 'view' => 'rejected']));

        $this->assertSame('Too short.', $testimonial->fresh()->rejection_reason);
    }

    #[Test]
    public function it_marks_an_approved_testimonial_as_published_and_explains_a_refusal(): void
    {
        Queue::fake();
        $approved = Testimonial::factory()->approved()->create();
        $pending = Testimonial::factory()->pending()->create();
        $administrator = $this->administrator();

        $this->actingAs($administrator)
            ->post(route('admin.testimonials.publication.create', $approved), ['version' => 1])
            ->assertRedirect(route('admin.testimonials.show', ['testimonial' => $approved->uuid, 'view' => 'published']));

        $this->actingAs($administrator)
            ->post(route('admin.testimonials.publication.create', $pending), ['version' => 1])
            ->assertSessionHasErrors('testimonial');
    }

    #[Test]
    public function it_answers_not_found_to_somebody_who_does_not_run_the_instance(): void
    {
        $testimonial = Testimonial::factory()->pending()->create();
        $dwight = User::factory()->create();

        $this->actingAs($dwight)->get(route('admin.testimonials.index'))->assertNotFound();
        $this->actingAs($dwight)->post(route('admin.testimonials.approval.create', $testimonial), ['version' => 1])->assertNotFound();
        $this->assertSame('pending', $testimonial->fresh()->moderation_status->value);
    }

    #[Test]
    public function it_answers_not_found_for_a_photo_that_does_not_exist(): void
    {
        $testimonial = Testimonial::factory()->approved()->create();

        $this->actingAs($this->administrator())
            ->get(route('admin.testimonials.photo.show', $testimonial))
            ->assertNotFound();
    }

    #[Test]
    public function it_confirms_a_removal_and_deletes_the_testimonial(): void
    {
        Queue::fake();
        $testimonial = Testimonial::factory()->removalRequested()->create();

        $this->actingAs($this->administrator())
            ->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('admin.testimonials.index', ['view' => 'removals']))
            ->assertSessionHas('status');

        $this->assertModelMissing($testimonial);
    }

    #[Test]
    public function it_refuses_to_delete_a_testimonial_that_was_not_withdrawn(): void
    {
        $testimonial = Testimonial::factory()->published()->create();

        $this->actingAs($this->administrator())
            ->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertSessionHasErrors('testimonial');

        $this->assertModelExists($testimonial);
    }

    #[Test]
    public function it_does_not_let_somebody_who_does_not_run_the_instance_confirm_a_removal(): void
    {
        $testimonial = Testimonial::factory()->removalRequested()->create();

        $this->actingAs(User::factory()->create())->delete(route('admin.testimonials.destroy', $testimonial))->assertNotFound();

        $this->assertModelExists($testimonial);
    }

    private function administrator(): User
    {
        $jan = User::factory()->create(['first_name' => 'Jan', 'last_name' => 'Levinson']);
        Administrator::factory()->create(['user_id' => $jan->id]);

        return $jan;
    }
}
