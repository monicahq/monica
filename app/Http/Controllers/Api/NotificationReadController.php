<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\MarkNotificationsAsRead;
use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationReadController extends Controller
{
    public function update(Request $request, Notification $notification): JsonResponse
    {
        abort_unless($request->user()->reachesSensitiveFields() || Notification::query()->whereKey($notification->id)->withoutSensitiveValues()->exists(), 404);

        new MarkNotificationsAsRead(
            user: $request->user(),
            notification: $notification,
        )->execute();

        return new NotificationResource($notification->refresh())->response()->setStatusCode(200);
    }

    public function updateAll(Request $request): JsonResponse
    {
        $marked = new MarkNotificationsAsRead(
            user: $request->user(),
            reachesSensitiveFields: $request->user()->reachesSensitiveFields(),
        )->execute();

        return response()->json(['data' => ['marked' => $marked]]);
    }
}
