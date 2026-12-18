<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Contracts;

use App\Helpers\CalendarDate;
use Carbon\CarbonImmutable;

/**
 * A calendar a recurring date can be written in. Years and months are the calendar's own numbering,
 * never ICU's: a month is its ordinal among the ordinary months of the year, and an intercalary
 * month carries the number of the month it doubles.
 */
interface CalendarSystem
{
    /** @return array{CarbonImmutable, CarbonImmutable} */
    public function supportedRange(): array;

    public function hasLeapMonths(): bool;

    /** @return list<array{month: int, isLeapMonth: bool, days: int}> */
    public function monthsOf(int $year): array;

    public function mayExist(int $month, bool $isLeapMonth, int $day): bool;

    public function toGregorian(int $year, int $month, bool $isLeapMonth, int $day): ?CarbonImmutable;

    public function fromGregorian(CarbonImmutable $date): ?CalendarDate;

    public function occurrenceIn(int $year, int $month, bool $isLeapMonth, int $day): ?CarbonImmutable;

    /**
     * @param  int<1, 12>  $month
     */
    public function monthName(int $month, bool $isLeapMonth, ?int $year): string;

    public function format(CalendarDate $date): string;
}
