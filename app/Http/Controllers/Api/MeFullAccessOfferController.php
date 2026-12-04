<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\MarkFullAccessOfferAsDismissed;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class MeFullAccessOfferController extends Controller
{
    public function update(Request $request): UserResource
    {
        new MarkFullAccessOfferAsDismissed(
            user: $request->user(),
        )->execute();

        return new UserResource($request->user()->refresh());
    }
}
