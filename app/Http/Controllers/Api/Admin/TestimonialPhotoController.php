<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TestimonialPhotoController extends Controller
{
    public function show(string $testimonial): StreamedResponse
    {
        $record = Testimonial::query()->where('uuid', $testimonial)->firstOrFail();

        abort_unless($record->hasPhoto(), 404);

        return Storage::disk((string) $record->photo_disk)->download((string) $record->photo_path, $record->photoFileName(), [
            'Content-Type' => 'image/webp',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
