<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TestimonialTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_gives_the_website_four_keys_and_nothing_about_its_author(): void
    {
        $pam = User::factory()->create(['first_name' => 'Pam', 'last_name' => 'Beesly', 'email' => 'pam@dundermifflin.test']);
        $testimonial = Testimonial::factory()->approved()->create([
            'user_id' => $pam->id,
            'display_name' => 'Pam B.',
            'body' => 'I keep a note on everyone I care about.',
            'website' => 'https://pam.example',
            'photo_disk' => 'local',
            'photo_path' => 'testimonials/abc/photo.webp',
        ]);

        $this->assertSame([
            'quote' => 'I keep a note on everyone I care about.',
            'name' => 'Pam B.',
            'website' => 'https://pam.example',
            'avatar' => 'pam-b.webp',
        ], $testimonial->forTheWebsite());
        $this->assertStringNotContainsString('dundermifflin', json_encode($testimonial->forTheWebsite(), JSON_THROW_ON_ERROR));
    }

    #[Test]
    public function it_has_no_avatar_for_the_website_without_a_photo(): void
    {
        $testimonial = Testimonial::factory()->approved()->create(['photo_path' => null]);

        $this->assertNull($testimonial->forTheWebsite()['avatar']);
    }

    #[Test]
    public function it_falls_back_to_a_plain_file_name_when_the_name_has_no_letters(): void
    {
        $testimonial = Testimonial::factory()->create(['display_name' => '？？？']);

        $this->assertSame('photo.webp', $testimonial->photoFileName());
    }

    #[Test]
    public function it_keeps_its_photo_in_a_folder_of_its_own(): void
    {
        $testimonial = Testimonial::factory()->create();

        $this->assertSame("testimonials/{$testimonial->uuid}", Testimonial::directoryFor($testimonial->uuid));
        $this->assertStringStartsWith('TES-', $testimonial->reference);
    }
}
