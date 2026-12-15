<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Testimonials;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TestimonialPhotoController extends Controller
{
    public function show(Request $request): StreamedResponse
    {
        $testimonial = Testimonial::query()
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->firstOrFail();

        abort_unless($testimonial->hasPhoto(), 404);

        return Storage::disk((string) $testimonial->photo_disk)->response((string) $testimonial->photo_path, null, [
            'Content-Type' => 'image/webp',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
