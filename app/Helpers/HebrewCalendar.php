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
 * The Hebrew calendar. Tishri is month 1 and Elul 12; Adar is month 6, and in a leap year Adar I is
 * month 6 doubled while Adar II is the ordinary 6, so a date of Adar falls in Adar II of a leap year.
 * A thirtieth missing from Heshvan, Kislev or Adar I falls on the first of the next month.
 */
class HebrewCalendar extends IntlBackedCalendar
{
    private const int ICU_ADAR_I = 5;

    private const int ICU_ADAR = 6;

    protected function calendar(): CalendarSystemEnum
    {
        return CalendarSystemEnum::Hebrew;
    }

    protected function icuName(): string
    {
        return 'hebrew';
    }

    protected function icuMonth(int $month, bool $isLeapMonth): int
    {
        if ($month < 6) {
            return $month - 1;
        }

        if ($month === 6) {
            return $isLeapMonth ? self::ICU_ADAR_I : self::ICU_ADAR;
        }

        return $month;
    }

    /** @return array{int, bool} */
    protected function monthOfIcu(int $index): array
    {
        if ($index < self::ICU_ADAR_I) {
            return [$index + 1, false];
        }

        if ($index === self::ICU_ADAR_I) {
            return [6, true];
        }

        if ($index === self::ICU_ADAR) {
            return [6, false];
        }

        return [$index, false];
    }

    protected function dayMissingFrom(int $year, int $month, bool $isLeapMonth, int $days): ?CarbonImmutable
    {
        return $this->toGregorian($year, $month, $isLeapMonth, $days)?->addDay();
    }

    public function hasLeapMonths(): bool
    {
        return true;
    }

    public function mayExist(int $month, bool $isLeapMonth, int $day): bool
    {
        if ($isLeapMonth && $month !== 6) {
            return false;
        }

        return $month >= 1 && $month <= 12 && $day >= 1 && $day <= 30;
    }

    public function monthName(int $month, bool $isLeapMonth, ?int $year): string
    {
        if ($month === 6) {
            return $this->adar($isLeapMonth, $year);
        }

        return match ($month) {
            1 => __('Tishri'),
            2 => __('Heshvan'),
            3 => __('Kislev'),
            4 => __('Tevet'),
            5 => __('Shevat'),
            7 => __('Nisan'),
            8 => __('Iyar'),
            9 => __('Sivan'),
            10 => __('Tamuz'),
            11 => __('Av'),
            12 => __('Elul'),
        };
    }

    public function dayAndMonth(int $day, int $month, bool $isLeapMonth, ?int $year): string
    {
        if ($month === 6 && $isLeapMonth) {
            return __(':day Adar I', ['day' => $day]);
        }

        if ($month === 6 && $this->isLeap($year)) {
            return __(':day Adar II', ['day' => $day]);
        }

        if ($month === 6) {
            return __(':day Adar', ['day' => $day]);
        }

        return match ($month) {
            1 => __(':day Tishri', ['day' => $day]),
            2 => __(':day Heshvan', ['day' => $day]),
            3 => __(':day Kislev', ['day' => $day]),
            4 => __(':day Tevet', ['day' => $day]),
            5 => __(':day Shevat', ['day' => $day]),
            7 => __(':day Nisan', ['day' => $day]),
            8 => __(':day Iyar', ['day' => $day]),
            9 => __(':day Sivan', ['day' => $day]),
            10 => __(':day Tamuz', ['day' => $day]),
            11 => __(':day Av', ['day' => $day]),
            12 => __(':day Elul', ['day' => $day]),
        };
    }

    private function adar(bool $isLeapMonth, ?int $year): string
    {
        if ($isLeapMonth) {
            return __('Adar I');
        }

        if ($this->isLeap($year)) {
            return __('Adar II');
        }

        return __('Adar');
    }

    private function isLeap(?int $year): bool
    {
        return $year !== null && count($this->monthsOf($year)) === 13;
    }
}
