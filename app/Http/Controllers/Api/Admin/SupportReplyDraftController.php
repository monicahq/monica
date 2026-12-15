<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Admin;

use App\Actions\DiscardSupportReplyDraft;
use App\Actions\SaveSupportReplyDraft;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\SupportReplyDraftResource;
use App\Models\SupportRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SupportReplyDraftController extends Controller
{
    public function update(Request $request, string $supportRequest): JsonResponse
    {
        $supportRequest = SupportRequest::query()->where('uuid', $supportRequest)->firstOrFail();

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:20000'],
        ]);

        $draft = new SaveSupportReplyDraft(
            administrator: $request->user(),
            supportRequest: $supportRequest,
            body: $validated['body'],
        )->execute();

        return new SupportReplyDraftResource($draft)->response()->setStatusCode(200);
    }

    public function destroy(Request $request, string $supportRequest): Response
    {
        $supportRequest = SupportRequest::query()->where('uuid', $supportRequest)->firstOrFail();

        new DiscardSupportReplyDraft(
            administrator: $request->user(),
            supportRequest: $supportRequest,
        )->execute();

        return response()->noContent();
    }
}
