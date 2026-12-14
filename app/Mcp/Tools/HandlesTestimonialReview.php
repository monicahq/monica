<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Mcp\Tools;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;

trait HandlesTestimonialReview
{
    use MirrorsAnApiCapability;

    public function shouldRegister(Request $request): bool
    {
        return $this->administersInstance($request);
    }

    public function handle(Request $request): Response
    {
        if (! $this->administersInstance($request)) {
            throw $this->doesNotExist(__('That testimonial does not exist.'));
        }

        $validated = $request->validate([
            'testimonial' => ['required', 'string'],
        ]);

        $testimonial = $this->testimonial($validated['testimonial']);

        return $this->answerThroughApi($request, $testimonial->uuid);
    }
}
