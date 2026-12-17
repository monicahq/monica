<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App;

use App\Enums\CalendarSystemEnum;
use App\Helpers\CalendarDate;
use App\Http\Controllers\Controller;
use App\ViewModels\CalendarDateControlViewModel;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CalendarDateControlController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'calendar' => ['required', Rule::enum(CalendarSystemEnum::class)],
            'year' => ['nullable', 'integer', 'between:1,9999'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'day' => ['nullable', 'integer', 'between:1,31'],
            'is_leap_month' => ['nullable', 'boolean'],
            'from' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $calendar = CalendarSystemEnum::from($validated['calendar']);
        $date = isset($validated['from'])
            ? $calendar->system()->fromGregorian(CarbonImmutable::parse($validated['from']))
            : new CalendarDate(
                calendar: $calendar,
                year: isset($validated['year']) ? (int) $validated['year'] : null,
                month: isset($validated['month']) ? (int) $validated['month'] : null,
                day: isset($validated['day']) ? (int) $validated['day'] : null,
                isLeapMonth: (bool) ($validated['is_leap_month'] ?? false),
            );

        $date ??= new CalendarDate(calendar: $calendar, year: null, month: null, day: null);

        return response()->json(new CalendarDateControlViewModel(user: $request->user(), date: $date)->toArray());
    }
}
