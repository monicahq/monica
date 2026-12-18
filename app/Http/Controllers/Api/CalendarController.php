<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Enums\CalendarSystemEnum;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'data' => array_map(function (CalendarSystemEnum $calendar): array {
                [$from, $to] = $calendar->coveredYears();

                return [
                    'id' => $calendar->value,
                    'name' => __($calendar->label()),
                    'supported_from' => $from,
                    'supported_to' => $to,
                    'has_leap_months' => $calendar->system()->hasLeapMonths(),
                ];
            }, CalendarSystemEnum::cases()),
        ]);
    }
}
