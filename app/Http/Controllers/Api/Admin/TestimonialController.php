<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Admin;

use App\Actions\ConfirmTestimonialRemoval;
use App\Exceptions\TestimonialIsRefused;
use App\Helpers\TestimonialQueue;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\TestimonialResource;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class TestimonialController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $queue = new TestimonialQueue((string) $request->string('view'));

        $perPage = max(1, min(
            (int) $request->query('per_page', (string) config('monica.api_default_items_per_page')),
            (int) config('monica.api_maximum_items_per_page'),
        ));

        $testimonials = $queue->query()->with('user')->paginate($perPage);

        return response()->json([
            'data' => array_map(
                fn (Testimonial $testimonial): array => new TestimonialResource($testimonial)->resolve($request),
                $testimonials->items(),
            ),
            'meta' => [
                'view' => $queue->view,
                'page' => $testimonials->currentPage(),
                'per_page' => $testimonials->perPage(),
                'total' => $testimonials->total(),
                'counts' => $queue->counts(),
            ],
        ]);
    }

    public function show(Request $request, string $testimonial): JsonResponse
    {
        $testimonial = Testimonial::query()
            ->where('uuid', $testimonial)
            ->with(['user', 'events'])
            ->firstOrFail();

        return new TestimonialResource($testimonial)->response()->setStatusCode(200);
    }

    public function destroy(Request $request, string $testimonial): Response
    {
        $testimonial = Testimonial::query()->where('uuid', $testimonial)->firstOrFail();

        try {
            new ConfirmTestimonialRemoval(administrator: $request->user(), testimonial: $testimonial)->execute();
        } catch (TestimonialIsRefused $e) {
            throw ValidationException::withMessages(['testimonial' => $e->getMessage()]);
        }

        return response()->noContent();
    }
}
