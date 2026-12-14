<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\ReviseTestimonial;
use App\Exceptions\TestimonialIsRefused;
use App\Http\Controllers\Controller;
use App\Http\Resources\TestimonialResource;
use App\Models\Testimonial;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TestimonialRevisionController extends Controller
{
    public function create(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:'.Testimonial::MAXIMUM_NAME_LENGTH],
            'body' => ['required', 'string', 'max:'.Testimonial::MAXIMUM_BODY_LENGTH],
            'website' => ['nullable', 'string', 'url:http,https', 'max:2048'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:'.Testimonial::MAXIMUM_PHOTO_SIZE_IN_KILOBYTES],
            'remove_photo' => ['nullable', 'boolean'],
            'consent' => ['accepted'],
        ]);

        $testimonial = Testimonial::query()
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->firstOrFail();

        try {
            $revised = new ReviseTestimonial(
                user: $request->user(),
                testimonial: $testimonial,
                displayName: $validated['display_name'],
                body: $validated['body'],
                website: $validated['website'] ?? null,
                photo: $request->file('photo'),
                removePhoto: (bool) ($validated['remove_photo'] ?? false),
                consent: true,
            )->execute();
        } catch (TestimonialIsRefused|AuthorizationException $e) {
            throw ValidationException::withMessages(['testimonial' => $e->getMessage()]);
        }

        return new TestimonialResource($revised)->response()->setStatusCode(200);
    }
}
