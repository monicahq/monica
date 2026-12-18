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
use Illuminate\Validation\ValidationException;

class CalendarYearController extends Controller
{
    public function show(Request $request, CalendarSystemEnum $calendar, int $year): JsonResponse
    {
        $system = $calendar->system();
        $months = $system->monthsOf($year);

        if ($months === []) {
            [$from, $to] = $calendar->coveredYears();

            throw ValidationException::withMessages(['year' => __('This calendar covers :from to :to only.', ['from' => $from, 'to' => $to])]);
        }

        return response()->json([
            'data' => [
                'calendar' => $calendar->value,
                'year' => $year,
                'months' => array_map(fn (array $month): array => [
                    'month' => $month['month'],
                    'is_leap_month' => $month['isLeapMonth'],
                    'name' => $system->monthName($month['month'], $month['isLeapMonth'], $year),
                    'days' => $month['days'],
                ], $months),
            ],
        ]);
    }
}
