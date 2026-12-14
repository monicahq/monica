<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Actions\PublishTestimonial;
use App\Exceptions\TestimonialIsRefused;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimonialPublicationController extends Controller
{
    public function create(Request $request, string $testimonial): RedirectResponse
    {
        $record = Testimonial::query()->where('uuid', $testimonial)->firstOrFail();

        $validated = $request->validate([
            'version' => ['required', 'integer', 'min:1'],
        ]);

        try {
            new PublishTestimonial(
                administrator: $request->user(),
                testimonial: $record,
                version: (int) $validated['version'],
            )->execute();
        } catch (AuthorizationException|TestimonialIsRefused $e) {
            return back()->withErrors(['testimonial' => $e->getMessage()]);
        }

        return redirect()->route('admin.testimonials.show', ['testimonial' => $record->uuid, 'view' => 'published'])
            ->with('status', __('Testimonial marked as published.'));
    }
}
