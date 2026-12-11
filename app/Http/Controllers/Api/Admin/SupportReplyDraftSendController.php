<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Admin;

use App\Actions\SendSupportReplyDraft;
use App\Enums\SupportRequestStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\SupportMessageResource;
use App\Models\SupportRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupportReplyDraftSendController extends Controller
{
    public function create(Request $request, string $supportRequest): JsonResponse
    {
        $supportRequest = SupportRequest::query()->where('uuid', $supportRequest)->firstOrFail();

        $validated = $request->validate([
            'status' => ['nullable', Rule::enum(SupportRequestStatusEnum::class)],
        ]);

        $reply = new SendSupportReplyDraft(
            administrator: $request->user(),
            supportRequest: $supportRequest,
            statusAfter: SupportRequestStatusEnum::tryFrom((string) ($validated['status'] ?? '')) ?? SupportRequestStatusEnum::WaitingOnUser,
        )->execute();

        return new SupportMessageResource($reply->load('attachments'))->response()->setStatusCode(201);
    }
}
