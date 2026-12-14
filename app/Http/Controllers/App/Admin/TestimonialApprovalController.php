<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Actions\ApproveTestimonial;
use App\Exceptions\TestimonialIsRefused;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimonialApprovalController extends Controller
{
    public function create(Request $request, string $testimonial): RedirectResponse
    {
        $validated = $request->validate([
            'version' => ['required', 'integer', 'min:1'],
        ]);

        $record = Testimonial::query()->where('uuid', $testimonial)->firstOrFail();

        try {
            new ApproveTestimonial(
                administrator: $request->user(),
                testimonial: $record,
                version: (int) $validated['version'],
            )->execute();
        } catch (TestimonialIsRefused $e) {
            return back()->withErrors(['testimonial' => $e->getMessage()]);
        }

        return redirect()->route('admin.testimonials.show', ['testimonial' => $record->uuid, 'view' => 'approved'])
            ->with('status', __('Testimonial approved. Its author was emailed.'));
    }
}
