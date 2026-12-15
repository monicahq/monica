<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Helpers\TimezoneCatalogue;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class TimezoneController extends Controller
{
    /**
     * The time zones the search of the Preferences screen offers, ordered by city, with the city and
     * the country written in the language of the request. Every one is accepted by Set your time zone.
     */
    public function index(): JsonResponse
    {
        $zones = array_map(fn (array $zone): array => [
            'timezone' => $zone['timezone'],
            'city' => $zone['city'],
            'country' => $zone['country'],
        ], TimezoneCatalogue::all());

        return response()->json(['data' => $zones]);
    }
}
