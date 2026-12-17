<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Admin;

use App\Actions\PublishTestimonial;
use App\Exceptions\TestimonialIsRefused;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\TestimonialResource;
use App\Models\Testimonial;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TestimonialPublicationController extends Controller
{
    public function create(Request $request, string $testimonial): JsonResponse
    {
        $testimonial = Testimonial::query()->where('uuid', $testimonial)->firstOrFail();

        $validated = $request->validate([
            'version' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $testimonial = new PublishTestimonial(
                administrator: $request->user(),
                testimonial: $testimonial,
                version: (int) $validated['version'],
            )->execute();
        } catch (AuthorizationException|TestimonialIsRefused $e) {
            throw ValidationException::withMessages(['testimonial' => $e->getMessage()]);
        }

        return new TestimonialResource($testimonial)->response()->setStatusCode(200);
    }
}
