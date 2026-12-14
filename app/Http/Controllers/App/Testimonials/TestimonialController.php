<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Testimonials;

use App\Actions\ReviseTestimonial;
use App\Actions\SubmitTestimonial;
use App\Actions\WithdrawTestimonial;
use App\Exceptions\TestimonialIsRefused;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\ViewModels\Testimonials\TestimonialViewModel;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        $viewModel = new TestimonialViewModel(user: $request->user());

        abort_unless($viewModel->isVisible(), 404);

        return view('app.testimonials.index', ['viewModel' => $viewModel]);
    }

    public function create(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:'.Testimonial::MAXIMUM_NAME_LENGTH],
            'body' => ['required', 'string', 'max:'.Testimonial::MAXIMUM_BODY_LENGTH],
            'website' => ['nullable', 'string', 'url:http,https', 'max:2048'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:'.Testimonial::MAXIMUM_PHOTO_SIZE_IN_KILOBYTES],
            'consent' => ['accepted'],
        ]);

        try {
            new SubmitTestimonial(
                user: $request->user(),
                displayName: $validated['display_name'],
                body: $validated['body'],
                website: $validated['website'] ?? null,
                photo: $request->file('photo'),
                consent: true,
            )->execute();
        } catch (TestimonialIsRefused $e) {
            return back()->withInput()->withErrors(['testimonial' => $e->getMessage()]);
        }

        return redirect()->route('settings.testimonials.index')
            ->with('status', __('Testimonial submitted. It is waiting for review, and you will get an email as soon as there is a decision.'));
    }

    public function edit(Request $request): View|RedirectResponse
    {
        $viewModel = new TestimonialViewModel(user: $request->user());

        abort_if($viewModel->testimonial() === null, 404);

        if ($viewModel->editability()->denied()) {
            return redirect()->route('settings.testimonials.index');
        }

        return view('app.testimonials.edit', ['viewModel' => $viewModel]);
    }

    public function update(Request $request): RedirectResponse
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
            new ReviseTestimonial(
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
            return back()->withInput()->withErrors(['testimonial' => $e->getMessage()]);
        }

        return redirect()->route('settings.testimonials.index')
            ->with('status', __('Testimonial sent for review again. You will get an email as soon as there is a decision.'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $testimonial = Testimonial::query()
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->firstOrFail();

        try {
            new WithdrawTestimonial(user: $request->user(), testimonial: $testimonial)->execute();
        } catch (TestimonialIsRefused $e) {
            return back()->withErrors(['testimonial' => $e->getMessage()]);
        }

        return redirect()->route('settings.testimonials.index')
            ->with('status', __('Testimonial withdrawn.'));
    }
}
