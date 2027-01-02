<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Policies;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TestimonialPolicyTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lets_an_author_edit_a_published_testimonial(): void
    {
        $pam = User::factory()->create(['first_name' => 'Pam', 'last_name' => 'Beesly']);
        $testimonial = Testimonial::factory()->published()->create(['user_id' => $pam->id]);

        $this->assertTrue(Gate::forUser($pam)->allows('update', $testimonial));
    }

    #[Test]
    public function it_refuses_an_edit_while_testimonials_are_switched_off(): void
    {
        $pam = User::factory()->create(['first_name' => 'Pam', 'last_name' => 'Beesly']);
        $testimonial = Testimonial::factory()->pending()->create(['user_id' => $pam->id]);
        config(['monica.testimonials_enabled' => false]);

        $response = Gate::forUser($pam)->inspect('update', $testimonial);

        $this->assertTrue($response->denied());
        $this->assertStringContainsString('switched off', (string) $response->message());
    }

    #[Test]
    public function it_refuses_an_edit_once_the_testimonial_waits_for_removal(): void
    {
        $pam = User::factory()->create(['first_name' => 'Pam', 'last_name' => 'Beesly']);
        $testimonial = Testimonial::factory()->removalRequested()->create(['user_id' => $pam->id]);

        $response = Gate::forUser($pam)->inspect('update', $testimonial);

        $this->assertTrue($response->denied());
        $this->assertStringContainsString('removed from the website', (string) $response->message());
    }

    #[Test]
    public function it_hides_the_testimonial_of_somebody_else(): void
    {
        $pam = User::factory()->create(['first_name' => 'Pam', 'last_name' => 'Beesly']);
        $jim = User::factory()->create(['first_name' => 'Jim', 'last_name' => 'Halpert']);
        $testimonial = Testimonial::factory()->pending()->create(['user_id' => $jim->id]);

        $response = Gate::forUser($pam)->inspect('update', $testimonial);

        $this->assertTrue($response->denied());
        $this->assertSame(404, $response->status());
    }

    #[Test]
    public function it_lets_an_administrator_publish_an_approved_testimonial(): void
    {
        $jan = User::factory()->create(['first_name' => 'Jan', 'last_name' => 'Levinson']);
        $testimonial = Testimonial::factory()->approved()->create();

        $this->assertTrue(Gate::forUser($jan)->allows('publish', $testimonial));
    }

    #[Test]
    public function it_refuses_to_publish_a_testimonial_that_is_not_approved(): void
    {
        $jan = User::factory()->create(['first_name' => 'Jan', 'last_name' => 'Levinson']);

        foreach ([Testimonial::factory()->pending(), Testimonial::factory()->rejected()] as $factory) {
            $response = Gate::forUser($jan)->inspect('publish', $factory->create());

            $this->assertTrue($response->denied());
            $this->assertSame('Only an approved testimonial can be marked as published.', $response->message());
        }
    }

    #[Test]
    public function it_refuses_to_publish_one_that_is_already_published_or_withdrawn(): void
    {
        $jan = User::factory()->create(['first_name' => 'Jan', 'last_name' => 'Levinson']);

        foreach ([Testimonial::factory()->published(), Testimonial::factory()->removalRequested()] as $factory) {
            $response = Gate::forUser($jan)->inspect('publish', $factory->create());

            $this->assertTrue($response->denied());
            $this->assertSame('This testimonial has already been published or withdrawn.', $response->message());
        }
    }

    #[Test]
    public function it_refuses_to_publish_while_an_earlier_version_waits_for_removal(): void
    {
        $jan = User::factory()->create(['first_name' => 'Jan', 'last_name' => 'Levinson']);
        $pam = User::factory()->create(['first_name' => 'Pam', 'last_name' => 'Beesly']);
        Testimonial::factory()->removalRequested()->create(['user_id' => $pam->id]);
        $newer = Testimonial::factory()->approved()->create(['user_id' => $pam->id]);

        $response = Gate::forUser($jan)->inspect('publish', $newer);

        $this->assertTrue($response->denied());
        $this->assertStringContainsString('removal confirmed', (string) $response->message());
    }

    #[Test]
    public function it_refuses_when_nobody_is_signed_in(): void
    {
        $testimonial = Testimonial::factory()->approved()->create();

        $this->assertFalse(Gate::forUser(null)->allows('update', $testimonial));
        $this->assertFalse(Gate::forUser(null)->allows('publish', $testimonial));
    }
}
