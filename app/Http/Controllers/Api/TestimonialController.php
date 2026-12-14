<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\SubmitTestimonial;
use App\Actions\WithdrawTestimonial;
use App\Exceptions\TestimonialIsRefused;
use App\Http\Controllers\Controller;
use App\Http\Resources\TestimonialResource;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class TestimonialController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return new TestimonialResource($this->testimonial($request))->response()->setStatusCode(200);
    }

    public function create(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:'.Testimonial::MAXIMUM_NAME_LENGTH],
            'body' => ['required', 'string', 'max:'.Testimonial::MAXIMUM_BODY_LENGTH],
            'website' => ['nullable', 'string', 'url:http,https', 'max:2048'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:'.Testimonial::MAXIMUM_PHOTO_SIZE_IN_KILOBYTES],
            'consent' => ['accepted'],
        ]);

        try {
            $testimonial = new SubmitTestimonial(
                user: $request->user(),
                displayName: $validated['display_name'],
                body: $validated['body'],
                website: $validated['website'] ?? null,
                photo: $request->file('photo'),
                consent: true,
            )->execute();
        } catch (TestimonialIsRefused $e) {
            throw ValidationException::withMessages(['testimonial' => $e->getMessage()]);
        }

        return new TestimonialResource($testimonial)->response()->setStatusCode(201);
    }

    public function destroy(Request $request): Response
    {
        try {
            new WithdrawTestimonial(user: $request->user(), testimonial: $this->testimonial($request))->execute();
        } catch (TestimonialIsRefused $e) {
            throw ValidationException::withMessages(['testimonial' => $e->getMessage()]);
        }

        return response()->noContent();
    }

    private function testimonial(Request $request): Testimonial
    {
        return Testimonial::query()
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->firstOrFail();
    }
}
