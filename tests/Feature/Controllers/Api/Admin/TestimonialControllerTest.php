<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\Admin;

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
    public function it_lists_a_view_with_a_count_per_view(): void
    {
        Testimonial::factory()->pending()->count(2)->create();
        Testimonial::factory()->approved()->create();

        $response = $this->withToken($this->administratorKey(['*', 'administration']))->json('GET', '/api/v1/admin/testimonials');

        $response->assertOk();
        $response->assertJsonCount(2, 'data');
        $response->assertJsonPath('meta.view', 'pending');
        $response->assertJsonPath('meta.counts', ['pending' => 2, 'approved' => 1, 'published' => 0, 'rejected' => 0, 'removals' => 0]);
    }

    #[Test]
    public function it_shows_a_testimonial_with_its_author_and_a_block_for_the_website_without_the_author(): void
    {
        $pam = User::factory()->create(['email' => 'pam@dundermifflin.test']);
        $testimonial = Testimonial::factory()->approved()->create(['user_id' => $pam->id]);
        $testimonial->events()->create(['kind' => 'submitted']);

        $response = $this->withToken($this->administratorKey(['*', 'administration']))->json('GET', "/api/v1/admin/testimonials/{$testimonial->uuid}");

        $response->assertOk();
        $response->assertJsonPath('data.attributes.author.email', 'pam@dundermifflin.test');
        $this->assertSame(['quote', 'name', 'website', 'avatar'], array_keys($response->json('data.attributes.for_the_website')));
    }

    #[Test]
    public function it_approves_rejects_and_publishes(): void
    {
        Queue::fake();
        Notification::fake();
        $key = $this->administratorKey(['*', 'administration']);
        $first = Testimonial::factory()->pending()->create();
        $second = Testimonial::factory()->pending()->create();

        $this->withToken($key)->json('POST', "/api/v1/admin/testimonials/{$first->uuid}/approval", ['version' => 1])
            ->assertOk()->assertJsonPath('data.attributes.moderation_status', 'approved');
        $this->withToken($key)->json('POST', "/api/v1/admin/testimonials/{$first->uuid}/publication")
            ->assertUnprocessable()->assertJsonValidationErrors('version');
        $this->withToken($key)->json('POST', "/api/v1/admin/testimonials/{$first->uuid}/publication", ['version' => 2])
            ->assertUnprocessable()->assertJsonValidationErrors('testimonial');
        $this->withToken($key)->json('POST', "/api/v1/admin/testimonials/{$first->uuid}/publication", ['version' => 1])
            ->assertOk()->assertJsonPath('data.attributes.publication_status', 'published');
        $this->withToken($key)->json('POST', "/api/v1/admin/testimonials/{$second->uuid}/rejection", ['version' => 1, 'reason' => 'Too short.'])
            ->assertOk()->assertJsonPath('data.attributes.rejection_reason', 'Too short.');
    }

    #[Test]
    public function it_refuses_a_stale_version_a_missing_reason_and_an_early_publication(): void
    {
        $key = $this->administratorKey(['*', 'administration']);
        $testimonial = Testimonial::factory()->pending()->create(['version' => 2]);

        $this->withToken($key)->json('POST', "/api/v1/admin/testimonials/{$testimonial->uuid}/approval", ['version' => 1])->assertUnprocessable()->assertJsonValidationErrors('testimonial');
        $this->withToken($key)->json('POST', "/api/v1/admin/testimonials/{$testimonial->uuid}/rejection", ['version' => 2])->assertUnprocessable()->assertJsonValidationErrors('reason');
        $this->withToken($key)->json('POST', "/api/v1/admin/testimonials/{$testimonial->uuid}/publication", ['version' => 2])->assertUnprocessable()->assertJsonValidationErrors('testimonial');
    }

    #[Test]
    public function it_confirms_a_removal(): void
    {
        Queue::fake();
        $testimonial = Testimonial::factory()->authorDeleted()->create();

        $this->withToken($this->administratorKey(['*', 'administration']))->json('DELETE', "/api/v1/admin/testimonials/{$testimonial->uuid}")->assertNoContent();

        $this->assertModelMissing($testimonial);
    }

    #[Test]
    public function it_answers_not_found_to_a_key_without_the_administration_scope_and_to_a_non_administrator(): void
    {
        $testimonial = Testimonial::factory()->pending()->create();
        $dwight = User::factory()->create();

        $this->withToken($this->administratorKey(['*']))->json('GET', '/api/v1/admin/testimonials')->assertNotFound();
        $this->withToken($dwight->createToken('Dwight', ['*', 'administration'])->plainTextToken)->json('GET', "/api/v1/admin/testimonials/{$testimonial->uuid}")->assertNotFound();
        $this->withToken($dwight->createToken('Dwight again', ['*', 'administration'])->plainTextToken)->json('DELETE', "/api/v1/admin/testimonials/{$testimonial->uuid}")->assertNotFound();
    }

    #[Test]
    public function it_still_answers_an_administrator_while_testimonials_are_switched_off(): void
    {
        config(['monica.testimonials_enabled' => false]);
        Testimonial::factory()->pending()->create();

        $this->withToken($this->administratorKey(['*', 'administration']))->json('GET', '/api/v1/admin/testimonials')->assertOk()->assertJsonCount(1, 'data');
    }

    /** @param  list<string>  $abilities */
    private function administratorKey(array $abilities): string
    {
        $user = User::factory()->create();
        Administrator::factory()->create(['user_id' => $user->id]);

        return $user->createToken('Testimonial desk', $abilities)->plainTextToken;
    }
}
