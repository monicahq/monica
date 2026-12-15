<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BillingResource;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function show(Request $request): BillingResource
    {
        return new BillingResource($request->user()->account);
    }
}
