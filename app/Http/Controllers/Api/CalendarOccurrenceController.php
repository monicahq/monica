<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Enums\CalendarSystemEnum;
use App\Helpers\CalendarDate;
use App\Http\Controllers\Controller;
use App\Rules\RecurringDateValue;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CalendarOccurrenceController extends Controller
{
    public function index(Request $request, CalendarSystemEnum $calendar): JsonResponse
    {
        $validated = $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'day' => ['required', 'integer', 'between:1,31'],
            'is_leap_month' => ['sometimes', 'boolean'],
            'year' => ['nullable', 'integer', 'between:1,9999'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'count' => ['nullable', 'integer', 'between:1,10'],
        ]);

        $date = new CalendarDate(
            calendar: $calendar,
            year: isset($validated['year']) ? (int) $validated['year'] : null,
            month: (int) $validated['month'],
            day: (int) $validated['day'],
            isLeapMonth: (bool) ($validated['is_leap_month'] ?? false),
        );
        $refusal = RecurringDateValue::refusalOf($date);

        if ($refusal !== null) {
            throw ValidationException::withMessages(['day' => $refusal]);
        }

        $from = isset($validated['from'])
            ? CarbonImmutable::parse($validated['from'])
            : CarbonImmutable::now($request->user()->timezone)->startOfDay();
        $occurrences = [];

        while (count($occurrences) < (int) ($validated['count'] ?? 1)) {
            $next = $date->nextOccurrence($from);

            if ($next === null) {
                break;
            }

            $occurrences[] = $next->toDateString();
            $from = $next->addDay();
        }

        return response()->json([
            'data' => [
                'calendar' => $calendar->value,
                'gregorian_equivalent' => $date->toGregorian()?->toDateString(),
                'occurrences' => $occurrences,
            ],
        ]);
    }
}
