<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OAuthConnection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class StatusController extends Controller
{
    public function show(): JsonResponse
    {
        try {
            DB::connection()->getPdo();
        } catch (Throwable) {
            return response()->json(['status' => 'error'], 503);
        }

        return response()->json([
            'status' => 'ok',
            'version' => config('monica.version'),
            'instance' => config('monica.instance'),
            'mobile' => [
                'api_version' => 1,
                'client_id' => OAuthConnection::MOBILE_CLIENT_ID,
                'scope' => OAuthConnection::API_SCOPE,
                'registration_enabled' => (bool) config('monica.registration_enabled'),
                'minimum_android_version' => config('monica.mobile.minimum_android_version') ?: null,
                'minimum_ios_version' => config('monica.mobile.minimum_ios_version') ?: null,
            ],
        ], 200);
    }
}
