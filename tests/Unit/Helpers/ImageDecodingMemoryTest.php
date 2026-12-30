<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\ImageDecodingMemory;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ImageDecodingMemoryTest extends TestCase
{
    #[Test]
    public function it_finds_room_for_an_image_that_fits_in_the_memory_left(): void
    {
        $limit = (string) ini_get('memory_limit');

        ini_set('memory_limit', (string) (memory_get_usage(true) + 64 * 1024 * 1024));

        try {
            $this->assertTrue(ImageDecodingMemory::isAvailableFor(1000 * 1000));
            $this->assertFalse(ImageDecodingMemory::isAvailableFor(8000 * 8000));
        } finally {
            ini_set('memory_limit', $limit);
        }
    }

    #[Test]
    public function it_finds_room_for_any_image_when_memory_has_no_limit(): void
    {
        $limit = (string) ini_get('memory_limit');

        ini_set('memory_limit', '-1');

        try {
            $this->assertTrue(ImageDecodingMemory::isAvailableFor(8192 * 8192));
        } finally {
            ini_set('memory_limit', $limit);
        }
    }
}
