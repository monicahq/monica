<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels;

use App\Enums\CalendarSystemEnum;
use App\Enums\DateFormatEnum;
use App\Helpers\AvailableLocales;
use App\Helpers\CalendarDate;
use App\Models\User;
use Carbon\CarbonImmutable;

/**
 * What the control writing a recurring date in another calendar offers for the date it holds: the
 * months of its year, the days of each, the day it next falls on, and why it cannot be kept.
 */
class CalendarDateControlViewModel
{
    public function __construct(
        private readonly ?User $user,
        private readonly CalendarDate $date,
    ) {}

    /** @return list<array{value: string, label: string}> */
    public static function calendars(): array
    {
        return array_map(
            fn (CalendarSystemEnum $calendar): array => ['value' => $calendar->value, 'label' => __($calendar->label())],
            CalendarSystemEnum::cases(),
        );
    }

    /**
     * @return array{
     *     calendar: string,
     *     year: int|null,
     *     month: int|null,
     *     day: int|null,
     *     isLeapMonth: bool,
     *     months: list<array{value: string, label: string, days: int}>,
     *     next: string|null,
     *     nextOn: string|null,
     *     gregorian: string|null,
     *     refusal: string|null,
     * }
     */
    public function toArray(): array
    {
        $months = $this->months();
        $next = $this->nextOccurrence();
        $isComplete = $this->date->isValid() && $this->date->isComplete();

        return [
            'calendar' => $this->date->calendar->value,
            'year' => $this->date->year,
            'month' => $this->date->month,
            'day' => $this->date->day,
            'isLeapMonth' => $this->date->isLeapMonth,
            'months' => $months,
            'next' => $next === null ? null : $this->nextLine($next),
            'nextOn' => $next?->toDateString(),
            'gregorian' => $isComplete ? $this->date->toGregorian()?->toDateString() : null,
            'refusal' => $this->date->year !== null && $months === [] ? $this->outOfRange() : null,
        ];
    }

    /**
     * The months of the year given, or every month a date may fall in when the year is unknown.
     *
     * @return list<array{value: string, label: string, days: int}>
     */
    private function months(): array
    {
        $system = $this->date->calendar->system();

        if ($this->date->year !== null) {
            return array_map(fn (array $month): array => [
                'value' => $this->valueOf($month['month'], $month['isLeapMonth']),
                'label' => $system->monthName($month['month'], $month['isLeapMonth'], $this->date->year),
                'days' => $month['days'],
            ], $system->monthsOf($this->date->year));
        }

        $months = [];

        foreach (range(1, 12) as $month) {
            foreach ([false, true] as $isLeapMonth) {
                $days = $this->longestMonth($month, $isLeapMonth);

                if ($days === 0) {
                    continue;
                }

                $months[] = [
                    'value' => $this->valueOf($month, $isLeapMonth),
                    'label' => $system->monthName($month, $isLeapMonth, null),
                    'days' => $days,
                ];
            }
        }

        return $months;
    }

    /** @param  int<1, 12>  $month */
    private function longestMonth(int $month, bool $isLeapMonth): int
    {
        $system = $this->date->calendar->system();

        for ($day = 31; $day >= 1; $day--) {
            if ($system->mayExist($month, $isLeapMonth, $day)) {
                return $day;
            }
        }

        return 0;
    }

    private function valueOf(int $month, bool $isLeapMonth): string
    {
        return $isLeapMonth ? "{$month}L" : (string) $month;
    }

    private function nextOccurrence(): ?CarbonImmutable
    {
        if (! $this->date->isValid() || $this->date->month === null) {
            return null;
        }

        $today = CarbonImmutable::parse(CarbonImmutable::now($this->user->timezone ?? (string) config('app.timezone'))->toDateString());

        return $this->date->nextOccurrence($today);
    }

    private function nextLine(CarbonImmutable $next): string
    {
        $format = $this->user?->date_format->value
            ?? (string) AvailableLocales::details(app()->getLocale())['date_format'];

        return __('Next on :date', ['date' => DateFormatEnum::write($next, $format)]);
    }

    private function outOfRange(): string
    {
        [$first, $last] = $this->date->calendar->coveredYears();

        return __('This calendar covers :from to :to only.', ['from' => $first, 'to' => $last]);
    }
}
