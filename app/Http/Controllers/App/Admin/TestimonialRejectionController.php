<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Actions\RejectTestimonial;
use App\Exceptions\TestimonialIsRefused;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimonialRejectionController extends Controller
{
    public function create(Request $request, string $testimonial): RedirectResponse
    {
        $validated = $request->validate([
            'version' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:'.RejectTestimonial::MAXIMUM_REASON_LENGTH],
        ]);

        $record = Testimonial::query()->where('uuid', $testimonial)->firstOrFail();

        try {
            new RejectTestimonial(
                administrator: $request->user(),
                testimonial: $record,
                version: (int) $validated['version'],
                reason: $validated['reason'],
            )->execute();
        } catch (TestimonialIsRefused $e) {
            return back()->withInput()->withErrors(['testimonial' => $e->getMessage()]);
        }

        return redirect()->route('admin.testimonials.show', ['testimonial' => $record->uuid, 'view' => 'rejected'])
            ->with('status', __('Testimonial rejected. Its author was emailed the reason.'));
    }
}
