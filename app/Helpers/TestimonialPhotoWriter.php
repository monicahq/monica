<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Actions\ResizeImage;
use App\Models\Testimonial;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Store the photo of a testimonial in a folder of its own, outside the files of the account, and
 * write down that it is there. The image is decoded and encoded again, which leaves behind every
 * metadata block the upload carried. Called inside the transaction that writes the testimonial,
 * so a rollback takes the file off the disk again. It answers the path of the photo it replaced.
 */
class TestimonialPhotoWriter
{
    public const int SIDE_IN_PIXELS = 256;

    public static function store(Testimonial $testimonial, UploadedFile $upload): ?string
    {
        $disk = (string) config('filesystems.default');
        $previous = $testimonial->photo_path;

        $path = new ResizeImage(
            file: $upload,
            width: self::SIDE_IN_PIXELS,
            height: self::SIDE_IN_PIXELS,
            path: Testimonial::directoryFor($testimonial->uuid),
            name: Str::uuid()->toString().'.webp',
            disk: $disk,
        )->execute();

        DB::afterRollBack(fn (): bool => Storage::disk($disk)->delete($path));

        $testimonial->update(['photo_disk' => $disk, 'photo_path' => $path]);

        return $previous;
    }
}
