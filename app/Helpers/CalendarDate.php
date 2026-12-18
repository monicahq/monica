<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\CalendarSystemEnum;
use Carbon\CarbonImmutable;

/**
 * A recurring date as it is written in its own calendar. Any part may be unknown: a date without a
 * year still comes round every year, and a date reduced to a year never does.
 */
readonly class CalendarDate
{
    private const int LONGEST_YEAR_IN_DAYS = 385;

    public function __construct(
        public CalendarSystemEnum $calendar,
        public ?int $year,
        public ?int $month,
        public ?int $day,
        public bool $isLeapMonth = false,
    ) {}

    public function isComplete(): bool
    {
        return $this->year !== null && $this->month !== null && $this->day !== null;
    }

    public function recurs(): bool
    {
        return $this->month !== null && $this->day !== null;
    }

    public function isValid(): bool
    {
        $system = $this->calendar->system();

        if ($this->isComplete()) {
            return $system->toGregorian($this->year, $this->month, $this->isLeapMonth, $this->day) !== null;
        }

        if ($this->recurs()) {
            return $system->mayExist($this->month, $this->isLeapMonth, $this->day);
        }

        if ($this->month !== null || $this->day !== null || $this->year === null) {
            return false;
        }

        return ! $this->isLeapMonth && $system->monthsOf($this->year) !== [];
    }

    public function toGregorian(): ?CarbonImmutable
    {
        if (! $this->isComplete()) {
            return null;
        }

        return $this->calendar->system()->toGregorian($this->year, $this->month, $this->isLeapMonth, $this->day);
    }

    /**
     * The occurrences falling on the days from one to the other, both included, whatever the
     * timezone of the bounds.
     *
     * @return list<CarbonImmutable>
     */
    public function occurrencesBetween(CarbonImmutable $from, CarbonImmutable $to): array
    {
        if (! $this->recurs()) {
            return [];
        }

        $system = $this->calendar->system();
        [$first, $last] = $system->supportedRange();
        $from = CarbonImmutable::parse($from->toDateString(), 'UTC')->max($first);
        $to = CarbonImmutable::parse($to->toDateString(), 'UTC')->min($last);

        if ($from->greaterThan($to)) {
            return [];
        }

        $occurrences = [];

        for ($year = $system->fromGregorian($from)->year - 1; $year <= $system->fromGregorian($to)->year; $year++) {
            $occurrence = $this->occurrenceIn($year);

            if ($occurrence === null) {
                continue;
            }

            if ($occurrence->toDateString() < $from->toDateString()) {
                continue;
            }

            if ($occurrence->toDateString() > $to->toDateString()) {
                continue;
            }

            $occurrences[] = $occurrence;
        }

        return $occurrences;
    }

    public function occurrenceIn(int $year): ?CarbonImmutable
    {
        if (! $this->recurs()) {
            return null;
        }

        if ($this->year !== null && $year < $this->year) {
            return null;
        }

        // The original day precedes any anniversaries, even when they use the ordinary month.
        if ($year === $this->year) {
            return $this->toGregorian();
        }

        return $this->calendar->system()->occurrenceIn($year, $this->month, $this->isLeapMonth, $this->day);
    }

    /** Start the search window no earlier than the date itself, comparing civil days. */
    public function searchFrom(CarbonImmutable $from): CarbonImmutable
    {
        $first = $this->toGregorian() ?? $this->calendar->system()->supportedRange()[0];

        return $first->toDateString() > $from->toDateString() ? $first : $from;
    }

    public function nextOccurrence(CarbonImmutable $from): ?CarbonImmutable
    {
        $from = $this->searchFrom($from);

        return $this->occurrencesBetween($from, $from->addDays(self::LONGEST_YEAR_IN_DAYS))[0] ?? null;
    }

    public function yearsCountedOn(CarbonImmutable $occurrence): ?int
    {
        if ($this->year === null) {
            return null;
        }

        $year = $this->calendar->system()->fromGregorian($occurrence)?->year;

        return $year === null ? null : $year - $this->year;
    }

    public function format(): string
    {
        return $this->calendar->system()->format($this);
    }
}
