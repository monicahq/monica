<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use Illuminate\Http\UploadedFile;
use Illuminate\Image\ImageException;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

/**
 * Resize an uploaded image to a box and write it to disk as WebP. An image too large to decode in the
 * memory left is refused before it is decoded, and a photo is cropped before it is turned upright,
 * since turning it at full size holds three copies of every pixel.
 */
class ResizeImage
{
    private const int MAX_SIDE_IN_PIXELS = 8192;

    private const int QUALITY = 80;

    private const int BYTES_PER_DECODED_PIXEL = 5;

    public function __construct(
        private readonly UploadedFile $file,
        private readonly int $width,
        private readonly int $height,
        private readonly string $path,
        private readonly string $name,
        private readonly string $disk,
    ) {}

    public function execute(): string
    {
        $this->validate();

        return $this->resize();
    }

    private function validate(): void
    {
        if ($this->width < 1 || $this->height < 1) {
            throw new InvalidArgumentException('The width and height must be positive');
        }

        $size = @getimagesize((string) $this->file->getRealPath());

        if ($size === false) {
            throw new InvalidArgumentException('The file is not an image');
        }

        if ($size[0] > self::MAX_SIDE_IN_PIXELS || $size[1] > self::MAX_SIDE_IN_PIXELS) {
            throw new InvalidArgumentException('The image must not be wider or taller than 8192 pixels');
        }

        if (! $this->fitsInMemory($size[0] * $size[1])) {
            throw new InvalidArgumentException(__('This photo has too many pixels to be processed. Try a smaller one.'));
        }
    }

    private function fitsInMemory(int $pixels): bool
    {
        $limit = ini_parse_quantity((string) ini_get('memory_limit'));

        if ($limit < 1) {
            return true;
        }

        return $limit - memory_get_usage() > $pixels * self::BYTES_PER_DECODED_PIXEL;
    }

    private function resize(): string
    {
        try {
            $image = ImageManager::usingDriver(Driver::class, autoOrientation: false)
                ->decodePath((string) $this->file->getRealPath());

            $orientation = $image->exif('IFD0.Orientation');
            $turnedOnItsSide = is_numeric($orientation) && in_array((int) $orientation, [5, 6, 7, 8], true);

            $webp = $image
                ->cover($turnedOnItsSide ? $this->height : $this->width, $turnedOnItsSide ? $this->width : $this->height)
                ->orient()
                ->encode(new WebpEncoder(quality: self::QUALITY))
                ->toString();
        } catch (Throwable $e) {
            throw new ImageException("Failed to process image: {$e->getMessage()}", 0, $e);
        }

        $path = trim("{$this->path}/{$this->name}", '/');

        if (! Storage::disk($this->disk)->put($path, $webp)) {
            throw new RuntimeException('The image could not be stored');
        }

        return $path;
    }
}
