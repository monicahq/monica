<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use Illuminate\Testing\TestView;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ImageDialogTest extends TestCase
{
    #[Test]
    public function it_opens_a_modal_dialog_named_after_its_title_and_the_position(): void
    {
        $rendered = $this->dialog(count: 3);

        $rendered->assertSee('role="dialog"', escape: false);
        $rendered->assertSee('aria-modal="true"', escape: false);
        $rendered->assertSee('aria-labelledby="photos-car-title photos-car-position"', escape: false);
        $rendered->assertSee('Ford Crown Victoria');
        $rendered->assertSee('1 of 3');
        $rendered->assertSee('aria-live="polite"', escape: false);
        $rendered->assertSee('<button type="button" @click="show(1)">Dashboard</button>', escape: false);
    }

    #[Test]
    public function it_names_the_ways_to_the_other_images_as_it_is_told(): void
    {
        $rendered = $this->dialog(count: 3);

        $rendered->assertSee('aria-label="Previous photo"', escape: false);
        $rendered->assertSee('aria-label="Next photo"', escape: false);
    }

    #[Test]
    public function it_offers_no_way_to_another_image_when_there_is_one(): void
    {
        $rendered = $this->dialog(count: 1);

        $rendered->assertDontSee('Previous photo');
        $rendered->assertDontSee('Next photo');
    }

    #[Test]
    public function it_loads_no_image_before_it_is_shown(): void
    {
        $rendered = $this->dialog(count: 2);

        $rendered->assertDontSee('src="https://monica.test/photos/2.webp"', escape: false);
        $rendered->assertSee('alt="Ford Crown Victoria, photo 2 of 2"', escape: false);
    }

    private function dialog(int $count): TestView
    {
        $images = array_map(fn (int $position): array => [
            'url' => "https://monica.test/photos/{$position}.webp",
            'description' => "Ford Crown Victoria, photo {$position} of {$count}",
            'width' => 2048,
            'height' => 1536,
        ], range(1, $count));

        $positions = array_map(fn (int $position): string => "{$position} of {$count}", range(1, $count));

        return $this->blade(
            '<x-image-dialog :images="$images" id="photos-car" title="Ford Crown Victoria" :positions="$positions" previous-label="Previous photo" next-label="Next photo"><button type="button" @click="show(1)">Dashboard</button></x-image-dialog>',
            ['images' => $images, 'positions' => $positions],
        );
    }
}
