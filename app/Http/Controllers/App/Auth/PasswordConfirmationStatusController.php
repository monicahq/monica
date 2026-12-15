<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PasswordConfirmationStatusController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $secondsSinceConfirmation = now()->unix() - (int) $request->session()->get('auth.password_confirmed_at', 0);

        return response()->json([
            'confirmed' => $secondsSinceConfirmation < (int) config('auth.password_timeout'),
        ]);
    }
}
