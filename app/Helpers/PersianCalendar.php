<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\CalendarSystemEnum;
use Override;

/**
 * The Solar Hijri calendar of Iran. ICU's leap years match those the University of Tehran's
 * calendar authority publishes for 1206 to 1498 (research R3).
 */
class PersianCalendar extends IntlBackedCalendar
{
    protected function calendar(): CalendarSystemEnum
    {
        return CalendarSystemEnum::Persian;
    }

    protected function icuName(): string
    {
        return 'persian';
    }

    #[Override]
    public function mayExist(int $month, bool $isLeapMonth, int $day): bool
    {
        if ($isLeapMonth || $month < 1 || $month > 12 || $day < 1) {
            return false;
        }

        return $day <= ($month <= 6 ? 31 : 30);
    }

    public function dayAndMonth(int $day, int $month, bool $isLeapMonth, ?int $year): string
    {
        return match ($month) {
            1 => __(':day Farvardin', ['day' => $day]),
            2 => __(':day Ordibehesht', ['day' => $day]),
            3 => __(':day Khordad', ['day' => $day]),
            4 => __(':day Tir', ['day' => $day]),
            5 => __(':day Mordad', ['day' => $day]),
            6 => __(':day Shahrivar', ['day' => $day]),
            7 => __(':day Mehr', ['day' => $day]),
            8 => __(':day Aban', ['day' => $day]),
            9 => __(':day Azar', ['day' => $day]),
            10 => __(':day Dey', ['day' => $day]),
            11 => __(':day Bahman', ['day' => $day]),
            12 => __(':day Esfand', ['day' => $day]),
        };
    }

    public function monthName(int $month, bool $isLeapMonth, ?int $year): string
    {
        return match ($month) {
            1 => __('Farvardin'),
            2 => __('Ordibehesht'),
            3 => __('Khordad'),
            4 => __('Tir'),
            5 => __('Mordad'),
            6 => __('Shahrivar'),
            7 => __('Mehr'),
            8 => __('Aban'),
            9 => __('Azar'),
            10 => __('Dey'),
            11 => __('Bahman'),
            12 => __('Esfand'),
        };
    }
}
