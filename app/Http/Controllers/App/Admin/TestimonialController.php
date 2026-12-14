<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Actions\ConfirmTestimonialRemoval;
use App\Exceptions\TestimonialIsRefused;
use App\Helpers\PageSize;
use App\Helpers\TestimonialQueue;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\ViewModels\Admin\TestimonialQueueViewModel;
use App\ViewModels\Admin\TestimonialReviewViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(Request $request, ?string $view = null): View
    {
        return view('app.admin.testimonials.index', [
            'viewModel' => new TestimonialQueueViewModel(
                administrator: $request->user(),
                queue: new TestimonialQueue((string) ($view ?? $request->string('view'))),
                size: PageSize::from($request, TestimonialQueueViewModel::PER_PAGE),
            ),
        ]);
    }

    public function show(Request $request, string $testimonial): View
    {
        return view('app.admin.testimonials.show', [
            'viewModel' => new TestimonialReviewViewModel(
                administrator: $request->user(),
                testimonial: Testimonial::query()->where('uuid', $testimonial)->firstOrFail(),
                queue: new TestimonialQueue((string) $request->string('view')),
            ),
        ]);
    }

    public function destroy(Request $request, string $testimonial): RedirectResponse
    {
        $record = Testimonial::query()->where('uuid', $testimonial)->firstOrFail();

        try {
            new ConfirmTestimonialRemoval(administrator: $request->user(), testimonial: $record)->execute();
        } catch (TestimonialIsRefused $e) {
            return back()->withErrors(['testimonial' => $e->getMessage()]);
        }

        return redirect()->route('admin.testimonials.index', ['view' => 'removals'])
            ->with('status', __('Removal confirmed. The testimonial and its photo were deleted.'));
    }
}
