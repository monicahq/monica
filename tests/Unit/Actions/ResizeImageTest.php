<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\ResizeImage;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ResizeImageTest extends TestCase
{
    #[Test]
    public function it_writes_a_webp_at_the_size_it_was_asked_for(): void
    {
        Storage::fake('local');

        $path = new ResizeImage(
            file: UploadedFile::fake()->image('dwight.jpg', 400, 400),
            width: 96,
            height: 96,
            path: 'photos/1',
            name: 'beets.webp',
            disk: 'local',
        )->execute();

        $this->assertEquals('photos/1/beets.webp', $path);

        Storage::disk('local')->assertExists($path);

        $size = getimagesizefromstring((string) Storage::disk('local')->get($path));

        $this->assertEquals(96, $size[0]);
        $this->assertEquals(96, $size[1]);
        $this->assertEquals('image/webp', $size['mime']);
    }

    #[Test]
    public function it_crops_a_rectangle_to_the_box_rather_than_squashing_it(): void
    {
        Storage::fake('local');

        $path = new ResizeImage(
            file: UploadedFile::fake()->image('michael.jpg', 800, 200),
            width: 96,
            height: 96,
            path: 'photos/1',
            name: 'boss.webp',
            disk: 'local',
        )->execute();

        $size = getimagesizefromstring((string) Storage::disk('local')->get($path));

        $this->assertEquals(96, $size[0]);
        $this->assertEquals(96, $size[1]);
    }

    #[Test]
    public function without_cropping_it_scales_a_rectangle_down_to_fit_the_box_and_keeps_its_proportions(): void
    {
        Storage::fake('local');

        $path = new ResizeImage(
            file: UploadedFile::fake()->image('crown-victoria.jpg', 800, 200),
            width: 400,
            height: 400,
            path: 'photos/1',
            name: 'car.webp',
            disk: 'local',
            crop: false,
        )->execute();

        $size = getimagesizefromstring((string) Storage::disk('local')->get($path));

        $this->assertEquals(400, $size[0]);
        $this->assertEquals(100, $size[1]);
        $this->assertEquals('image/webp', $size['mime']);
    }

    #[Test]
    public function without_cropping_it_never_enlarges_a_small_image(): void
    {
        Storage::fake('local');

        $path = new ResizeImage(
            file: UploadedFile::fake()->image('stapler.png', 300, 200),
            width: 2048,
            height: 2048,
            path: 'photos/1',
            name: 'stapler.webp',
            disk: 'local',
            crop: false,
        )->execute();

        $size = getimagesizefromstring((string) Storage::disk('local')->get($path));

        $this->assertEquals(300, $size[0]);
        $this->assertEquals(200, $size[1]);
        $this->assertEquals('image/webp', $size['mime']);
    }

    /** @return array<string, array{0: int, 1: int}> */
    public static function dimensionsThatAreNotPositive(): array
    {
        return [
            'a width of zero' => [0, 96],
            'a negative height' => [96, -10],
        ];
    }

    #[Test]
    #[DataProvider('dimensionsThatAreNotPositive')]
    public function it_refuses_a_dimension_that_is_not_positive(int $width, int $height): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ResizeImage(
            file: UploadedFile::fake()->image('pam.jpg'),
            width: $width,
            height: $height,
            path: 'photos/1',
            name: 'art.webp',
            disk: 'local',
        )->execute();
    }

    /** @return array<string, array{0: int, 1: int}> */
    public static function imagesLargerThanTheLimit(): array
    {
        return [
            'one pixel too wide' => [8193, 1],
            'one pixel too tall' => [1, 8193],
        ];
    }

    #[Test]
    #[DataProvider('imagesLargerThanTheLimit')]
    public function it_refuses_an_image_larger_than_the_limit_before_decoding_it(int $width, int $height): void
    {
        Storage::fake('local');

        $this->expectExceptionMessage('The image must not be wider or taller than 8192 pixels');

        new ResizeImage(
            file: UploadedFile::fake()->image('creed.png', $width, $height),
            width: 96,
            height: 96,
            path: 'photos/1',
            name: 'creed.webp',
            disk: 'local',
        )->execute();
    }

    #[Test]
    public function it_refuses_a_file_that_is_not_an_image(): void
    {
        Storage::fake('local');

        $this->expectExceptionMessage('The file is not an image');

        new ResizeImage(
            file: UploadedFile::fake()->createWithContent('kevin.png', 'famous chili'),
            width: 96,
            height: 96,
            path: 'photos/1',
            name: 'kevin.webp',
            disk: 'local',
        )->execute();
    }

    /** @return array<string, array{0: int, 1: string, 2: string}> */
    public static function sidewaysPhotos(): array
    {
        return [
            'turned a quarter clockwise' => [6, 'red', 'blue'],
            'turned a quarter anticlockwise' => [8, 'blue', 'red'],
        ];
    }

    #[Test]
    #[DataProvider('sidewaysPhotos')]
    public function it_turns_a_sideways_photo_upright_and_fits_it_to_the_box(int $orientation, string $top, string $bottom): void
    {
        Storage::fake('local');

        $path = new ResizeImage(
            file: $this->photoTakenSideways(orientation: $orientation, width: 400, height: 200),
            width: 96,
            height: 48,
            path: 'photos/1',
            name: 'angela.webp',
            disk: 'local',
        )->execute();

        $webp = imagecreatefromstring((string) Storage::disk('local')->get($path));

        $this->assertNotFalse($webp);
        $this->assertEquals(96, imagesx($webp));
        $this->assertEquals(48, imagesy($webp));
        $this->assertEquals($top, $this->colourAt($webp, 48, 4));
        $this->assertEquals($bottom, $this->colourAt($webp, 48, 43));
    }

    #[Test]
    public function it_turns_a_sideways_photo_upright_without_holding_two_copies_of_it_in_memory(): void
    {
        Storage::fake('local');

        $photo = $this->photoTakenSideways(orientation: 6, width: 3000, height: 2000);

        gc_collect_cycles();
        memory_reset_peak_usage();
        $before = memory_get_usage();

        new ResizeImage(
            file: $photo,
            width: 512,
            height: 512,
            path: 'photos/1',
            name: 'stanley.webp',
            disk: 'local',
        )->execute();

        $this->assertLessThan(3000 * 2000 * 4 * 2, memory_get_peak_usage() - $before);
    }

    #[Test]
    public function it_refuses_an_image_too_large_to_decode_in_the_memory_left(): void
    {
        Storage::fake('local');

        $startOfFrame = "\xFF\xC0\x00\x11\x08".pack('n', 8000).pack('n', 8000)."\x03\x01\x22\x00\x02\x11\x01\x03\x11\x01";
        $limit = (string) ini_get('memory_limit');

        ini_set('memory_limit', (string) (memory_get_usage(true) + 64 * 1024 * 1024));

        try {
            $this->expectException(InvalidArgumentException::class);
            $this->expectExceptionMessage('This photo has too many pixels to be processed. Try a smaller one.');

            new ResizeImage(
                file: UploadedFile::fake()->createWithContent('toby.jpg', "\xFF\xD8{$startOfFrame}\xFF\xD9"),
                width: 96,
                height: 96,
                path: 'photos/1',
                name: 'toby.webp',
                disk: 'local',
            )->execute();
        } finally {
            ini_set('memory_limit', $limit);
        }
    }

    private function photoTakenSideways(int $orientation, int $width, int $height): UploadedFile
    {
        $image = imagecreatetruecolor($width, $height);
        imagefilledrectangle($image, 0, 0, intdiv($width, 2) - 1, $height - 1, (int) imagecolorallocate($image, 255, 0, 0));
        imagefilledrectangle($image, intdiv($width, 2), 0, $width - 1, $height - 1, (int) imagecolorallocate($image, 0, 0, 255));

        ob_start();
        imagejpeg($image, null, 90);
        $jpeg = (string) ob_get_clean();

        $tiff = "MM\x00\x2A\x00\x00\x00\x08\x00\x01\x01\x12\x00\x03\x00\x00\x00\x01".pack('n', $orientation)."\x00\x00\x00\x00\x00\x00";
        $exif = "\xFF\xE1".pack('n', strlen($tiff) + 8)."Exif\x00\x00{$tiff}";

        return UploadedFile::fake()->createWithContent('jim.jpg', substr($jpeg, 0, 2).$exif.substr($jpeg, 2));
    }

    private function colourAt(GdImage $image, int $x, int $y): string
    {
        $rgb = imagecolorat($image, $x, $y);

        return match (true) {
            ($rgb >> 16 & 255) > 200 && ($rgb & 255) < 60 => 'red',
            ($rgb & 255) > 200 && ($rgb >> 16 & 255) < 60 => 'blue',
            default => 'neither',
        };
    }
}
