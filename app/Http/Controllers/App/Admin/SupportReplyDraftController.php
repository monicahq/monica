<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Actions\DiscardSupportReplyDraft;
use App\Actions\SaveSupportReplyDraft;
use App\Http\Controllers\Controller;
use App\Models\SupportRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SupportReplyDraftController extends Controller
{
    public function update(Request $request, string $supportRequest): RedirectResponse
    {
        $supportRequest = SupportRequest::query()->where('uuid', $supportRequest)->firstOrFail();

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:20000'],
        ]);

        new SaveSupportReplyDraft(
            administrator: $request->user(),
            supportRequest: $supportRequest,
            body: $validated['body'],
        )->execute();

        return redirect()->route('admin.support.show', ['supportRequest' => $supportRequest->uuid])
            ->with('status', __('Your draft is saved.'));
    }

    public function destroy(Request $request, string $supportRequest): RedirectResponse
    {
        $supportRequest = SupportRequest::query()->where('uuid', $supportRequest)->firstOrFail();

        new DiscardSupportReplyDraft(
            administrator: $request->user(),
            supportRequest: $supportRequest,
        )->execute();

        return redirect()->route('admin.support.show', ['supportRequest' => $supportRequest->uuid])
            ->with('status', __('Your draft is discarded.'));
    }
}
