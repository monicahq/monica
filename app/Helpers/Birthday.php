<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\ReminderOccurrenceCategoryEnum;
use App\Models\FieldValue;
use Carbon\CarbonImmutable;

class Birthday
{
    public function __construct(
        private readonly FieldValue $value,
        private readonly CarbonImmutable $today,
    ) {}

    public function next(): ?CarbonImmutable
    {
        if (! $this->value->calendar_system->isGregorian()) {
            $next = $this->value->calendarDate()?->nextOccurrence(CarbonImmutable::parse($this->today->toDateString()));

            return $next === null ? null : CarbonImmutable::parse($next->toDateString(), $this->today->timezone);
        }

        if ($this->value->month_is_unknown || $this->value->value_date === null) {
            return null;
        }

        return $this->nextAnniversary($this->value->value_date);
    }

    public function daysUntilNext(): ?int
    {
        $next = $this->next();

        if ($next === null) {
            return null;
        }

        return (int) $this->today->diffInDays($next);
    }

    public function isUpcoming(): bool
    {
        $days = $this->daysUntilNext();

        return $days !== null && $days <= ReminderOccurrenceCategoryEnum::UPCOMING_DAYS;
    }

    public function age(): ?int
    {
        $date = $this->value->value_date;

        if ($this->value->year_is_unknown || $this->value->month_is_unknown || $date === null) {
            return null;
        }

        if ($date->toDateString() > $this->today->toDateString()) {
            return null;
        }

        return $this->today->year - $date->year - ($this->inYear($date, $this->today->year)->toDateString() > $this->today->toDateString() ? 1 : 0);
    }

    /**
     * How many years the next birthday completes, counted in the calendar the date is written in,
     * which is not the age when that calendar's years are shorter.
     */
    public function yearsTurnedOnNext(): ?int
    {
        $next = $this->next();

        if ($next === null) {
            return null;
        }

        return $this->value->calendarDate()?->yearsCountedOn(CarbonImmutable::parse($next->toDateString()));
    }

    private function nextAnniversary(CarbonImmutable $birthday): CarbonImmutable
    {
        $thisYear = $this->inYear($birthday, $this->today->year);

        return $thisYear->toDateString() < $this->today->toDateString()
            ? $this->inYear($birthday, $this->today->year + 1)
            : $thisYear;
    }

    private function inYear(CarbonImmutable $birthday, int $year): CarbonImmutable
    {
        $daysInMonth = CarbonImmutable::create($year, $birthday->month, 1, 0, 0, 0, $this->today->timezone)->daysInMonth;

        return CarbonImmutable::create($year, $birthday->month, min($birthday->day, $daysInMonth), 0, 0, 0, $this->today->timezone);
    }
}
