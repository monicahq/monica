<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Actions\LinkSupportIssue;
use App\Actions\UnlinkSupportIssue;
use App\Http\Controllers\Controller;
use App\Models\SupportIssueLink;
use App\Models\SupportRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SupportIssueLinkController extends Controller
{
    public function create(Request $request, string $supportRequest): RedirectResponse
    {
        $supportRequest = SupportRequest::query()->where('uuid', $supportRequest)->firstOrFail();

        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:255'],
        ]);

        new LinkSupportIssue(
            administrator: $request->user(),
            supportRequest: $supportRequest,
            reference: $validated['reference'],
        )->execute();

        return redirect()->route('admin.support.show', ['supportRequest' => $supportRequest->uuid])
            ->with('status', __('Issue linked.'));
    }

    public function destroy(Request $request, string $supportRequest, string $issueLink): RedirectResponse
    {
        $supportRequest = SupportRequest::query()->where('uuid', $supportRequest)->firstOrFail();
        $issueLink = SupportIssueLink::query()->where('uuid', $issueLink)->firstOrFail();

        new UnlinkSupportIssue(
            administrator: $request->user(),
            supportRequest: $supportRequest,
            issueLink: $issueLink,
        )->execute();

        return redirect()->route('admin.support.show', ['supportRequest' => $supportRequest->uuid])
            ->with('status', __('Issue unlinked.'));
    }
}
