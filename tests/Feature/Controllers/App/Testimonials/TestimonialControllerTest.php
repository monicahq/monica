<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Testimonials;

use App\Models\Administrator;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TestimonialControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_the_form_to_somebody_who_has_none(): void
    {
        $this->instanceRunBy();

        $this->actingAs(User::factory()->create())
            ->get(route('settings.testimonials.index'))
            ->assertOk()
            ->assertSee('Share your experience')
            ->assertSee('monicahq.com');
    }

    #[Test]
    public function it_leaves_the_agreement_unticked_by_default(): void
    {
        $this->instanceRunBy();

        $response = $this->actingAs(User::factory()->create())->get(route('settings.testimonials.index'));

        $this->assertDoesNotMatchRegularExpression('/id="consent"[^>]*checked/', $response->getContent());
    }

    #[Test]
    public function it_answers_not_found_while_the_feature_is_off_and_nothing_was_written(): void
    {
        $this->instanceRunBy();
        config(['monica.testimonials_enabled' => false]);

        $this->actingAs(User::factory()->create())
            ->get(route('settings.testimonials.index'))
            ->assertNotFound();
    }

    #[Test]
    public function it_keeps_the_status_screen_while_the_feature_is_off(): void
    {
        config(['monica.testimonials_enabled' => false]);
        $pam = User::factory()->create();
        Testimonial::factory()->pending()->create(['user_id' => $pam->id, 'body' => 'Reminders made me stay.']);

        $this->actingAs($pam)
            ->get(route('settings.testimonials.index'))
            ->assertOk()
            ->assertSee('Reminders made me stay.')
            ->assertSee('Waiting for review');
    }

    #[Test]
    public function it_submits_and_redirects_with_a_confirmation(): void
    {
        Queue::fake();
        Notification::fake();
        $this->instanceRunBy();
        $pam = User::factory()->create();

        $this->actingAs($pam)
            ->post(route('settings.testimonials.create'), [
                'display_name' => 'Pam B.',
                'body' => 'I keep a note on everyone.',
                'consent' => '1',
            ])
            ->assertRedirect(route('settings.testimonials.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('testimonials', ['user_id' => $pam->id, 'display_name' => 'Pam B.']);
    }

    #[Test]
    public function it_refuses_a_submission_without_the_agreement(): void
    {
        $this->instanceRunBy();
        $pam = User::factory()->create();

        $this->actingAs($pam)
            ->post(route('settings.testimonials.create'), ['display_name' => 'Pam B.', 'body' => 'Words'])
            ->assertSessionHasErrors('consent');

        $this->assertDatabaseMissing('testimonials', ['user_id' => $pam->id]);
    }

    #[Test]
    public function it_refuses_a_website_with_another_scheme_and_a_photo_that_is_too_large(): void
    {
        $this->instanceRunBy();

        $this->actingAs(User::factory()->create())
            ->post(route('settings.testimonials.create'), [
                'display_name' => 'Pam B.',
                'body' => 'Words',
                'website' => 'javascript:alert(1)',
                'photo' => UploadedFile::fake()->create('large.jpg', 2049, 'image/jpeg'),
                'consent' => '1',
            ])
            ->assertSessionHasErrors(['website', 'photo']);
    }

    #[Test]
    public function it_puts_the_focus_on_the_first_refused_field_when_the_form_comes_back(): void
    {
        $this->instanceRunBy();

        $response = $this->actingAs(User::factory()->create())
            ->from(route('settings.testimonials.index'))
            ->followingRedirects()
            ->post(route('settings.testimonials.create'), [
                'display_name' => 'Pam B.',
                'body' => 'Words',
                'website' => 'javascript:alert(1)',
                'photo' => UploadedFile::fake()->create('large.jpg', 2049, 'image/jpeg'),
                'consent' => '1',
            ])
            ->assertOk();

        $this->assertMatchesRegularExpression('/id="website"[^>]*\sautofocus/', $response->getContent());
        $this->assertDoesNotMatchRegularExpression('/id="(display_name|body|photo|consent)"[^>]*\sautofocus/', $response->getContent());
    }

    #[Test]
    public function it_puts_the_focus_on_no_field_before_anything_is_refused(): void
    {
        $this->instanceRunBy();

        $response = $this->actingAs(User::factory()->create())->get(route('settings.testimonials.index'))->assertOk();

        $this->assertDoesNotMatchRegularExpression('/id="(display_name|body|website|photo|consent)"[^>]*\sautofocus/', $response->getContent());
    }

    #[Test]
    public function it_shows_the_form_again_with_the_reason_when_the_action_refuses(): void
    {
        $this->instanceRunBy();
        config(['monica.testimonials_enabled' => false]);
        $pam = User::factory()->create();

        $this->actingAs($pam)
            ->post(route('settings.testimonials.create'), ['display_name' => 'Pam B.', 'body' => 'Words', 'consent' => '1'])
            ->assertSessionHasErrors('testimonial');
    }

    #[Test]
    public function it_shows_the_entry_in_the_settings_only_while_the_feature_is_offered(): void
    {
        $this->instanceRunBy();
        $pam = User::factory()->create();

        $this->actingAs($pam)->get(route('settings.profile.index'))->assertSee(route('settings.testimonials.index'), escape: false);

        config(['monica.testimonials_enabled' => false]);

        $this->actingAs($pam)->get(route('settings.profile.index'))->assertDontSee(route('settings.testimonials.index'), escape: false);
    }

    #[Test]
    public function it_gives_a_user_only_their_own_photo(): void
    {
        $this->instanceRunBy();
        $pam = User::factory()->create();
        Testimonial::factory()->create(['photo_disk' => 'local', 'photo_path' => 'testimonials/x/y.webp']);

        $this->actingAs($pam)->get(route('settings.testimonials.photo.show'))->assertNotFound();
    }

    #[Test]
    public function it_withdraws_an_unpublished_testimonial_and_redirects(): void
    {
        Queue::fake();
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->pending()->create(['user_id' => $pam->id]);

        $this->actingAs($pam)
            ->delete(route('settings.testimonials.destroy'))
            ->assertRedirect(route('settings.testimonials.index'))
            ->assertSessionHas('status');

        $this->assertModelMissing($testimonial);
    }

    #[Test]
    public function it_shows_the_withdrawal_warning_for_a_published_testimonial(): void
    {
        $pam = User::factory()->create();
        Testimonial::factory()->published()->create(['user_id' => $pam->id]);

        $this->actingAs($pam)
            ->get(route('settings.testimonials.index'))
            ->assertOk()
            ->assertSee('Withdraw your testimonial')
            ->assertSee('queued for removal');
    }

    #[Test]
    public function it_offers_a_fresh_form_while_removal_is_pending(): void
    {
        $this->instanceRunBy();
        $author = User::factory()->create();
        Testimonial::factory()->removalRequested()->create(['user_id' => $author->id, 'body' => 'Withdrawn words']);

        $response = $this->actingAs($author)->get(route('settings.testimonials.index'))
            ->assertOk()
            ->assertSee('Waiting to be removed')
            ->assertSee('Submit testimonial')
            ->assertDontSee('Withdraw testimonial');

        $this->assertDoesNotMatchRegularExpression('/<textarea[^>]*>[^<]*Withdrawn words/', $response->getContent());
    }

    #[Test]
    public function it_offers_no_withdrawal_once_the_testimonial_waits_for_removal(): void
    {
        $pam = User::factory()->create();
        Testimonial::factory()->removalRequested()->create(['user_id' => $pam->id]);

        $this->actingAs($pam)
            ->get(route('settings.testimonials.index'))
            ->assertOk()
            ->assertSee('Waiting to be removed')
            ->assertDontSee('Withdraw testimonial');
    }

    #[Test]
    public function it_answers_not_found_when_there_is_nothing_to_withdraw(): void
    {
        $this->actingAs(User::factory()->create())->delete(route('settings.testimonials.destroy'))->assertNotFound();
    }

    #[Test]
    public function it_shows_the_edit_form_filled_with_what_was_written(): void
    {
        $pam = User::factory()->create();
        Testimonial::factory()->rejected()->create(['user_id' => $pam->id, 'body' => 'Reminders made me stay.']);

        $this->actingAs($pam)
            ->get(route('settings.testimonials.edit'))
            ->assertOk()
            ->assertSee('Edit your testimonial')
            ->assertSee('Reminders made me stay.');
    }

    #[Test]
    public function it_sends_the_author_back_to_the_status_when_the_testimonial_cannot_be_edited(): void
    {
        $pam = User::factory()->create();
        Testimonial::factory()->removalRequested()->create(['user_id' => $pam->id]);

        $this->actingAs($pam)->get(route('settings.testimonials.edit'))->assertRedirect(route('settings.testimonials.index'));
    }

    #[Test]
    public function it_updates_and_redirects_with_a_confirmation(): void
    {
        Queue::fake();
        Notification::fake();
        $pam = User::factory()->create();
        $testimonial = Testimonial::factory()->rejected()->create(['user_id' => $pam->id]);

        $this->actingAs($pam)
            ->put(route('settings.testimonials.update'), ['display_name' => 'Pam B.', 'body' => 'More words.', 'consent' => '1'])
            ->assertRedirect(route('settings.testimonials.index'))
            ->assertSessionHas('status');

        $this->assertSame('pending', $testimonial->fresh()->moderation_status->value);
    }

    #[Test]
    public function it_refuses_an_update_without_the_agreement(): void
    {
        $pam = User::factory()->create();
        Testimonial::factory()->rejected()->create(['user_id' => $pam->id]);

        $this->actingAs($pam)
            ->put(route('settings.testimonials.update'), ['display_name' => 'Pam B.', 'body' => 'More words.'])
            ->assertSessionHasErrors('consent');
    }

    #[Test]
    public function it_shows_the_reason_when_an_update_is_refused_by_the_action(): void
    {
        $pam = User::factory()->create();
        Testimonial::factory()->removalRequested()->create(['user_id' => $pam->id]);

        $this->actingAs($pam)
            ->put(route('settings.testimonials.update'), ['display_name' => 'Pam B.', 'body' => 'More words.', 'consent' => '1'])
            ->assertSessionHasErrors('testimonial');
    }

    private function instanceRunBy(): User
    {
        $jan = User::factory()->create(['first_name' => 'Jan', 'last_name' => 'Levinson']);
        Administrator::factory()->create(['user_id' => $jan->id]);

        return $jan;
    }
}
