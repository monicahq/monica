<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Admin;

use App\Actions\LinkSupportIssue;
use App\Actions\UnlinkSupportIssue;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\SupportIssueLinkResource;
use App\Models\SupportIssueLink;
use App\Models\SupportRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SupportIssueLinkController extends Controller
{
    public function create(Request $request, string $supportRequest): JsonResponse
    {
        $supportRequest = SupportRequest::query()->where('uuid', $supportRequest)->firstOrFail();

        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:255'],
        ]);

        $issueLink = new LinkSupportIssue(
            administrator: $request->user(),
            supportRequest: $supportRequest,
            reference: $validated['reference'],
        )->execute();

        return new SupportIssueLinkResource($issueLink)->response()->setStatusCode(201);
    }

    public function destroy(Request $request, string $supportRequest, string $issueLink): Response
    {
        $supportRequest = SupportRequest::query()->where('uuid', $supportRequest)->firstOrFail();
        $issueLink = SupportIssueLink::query()->where('uuid', $issueLink)->firstOrFail();

        new UnlinkSupportIssue(
            administrator: $request->user(),
            supportRequest: $supportRequest,
            issueLink: $issueLink,
        )->execute();

        return response()->noContent();
    }
}
