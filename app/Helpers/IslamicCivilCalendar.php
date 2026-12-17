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
 * The tabular Islamic calendar. Local observance follows the sighting of the moon and can differ by
 * a day or two, which the screen that offers it says. Odd months and Dhu al-Hijjah of a leap year
 * hold thirty days, the other months twenty nine.
 */
class IslamicCivilCalendar extends IntlBackedCalendar
{
    protected function calendar(): CalendarSystemEnum
    {
        return CalendarSystemEnum::IslamicCivil;
    }

    protected function icuName(): string
    {
        return 'islamic-civil';
    }

    #[Override]
    public function mayExist(int $month, bool $isLeapMonth, int $day): bool
    {
        if ($isLeapMonth || $month < 1 || $month > 12 || $day < 1) {
            return false;
        }

        return $day <= ($month % 2 === 1 || $month === 12 ? 30 : 29);
    }

    public function dayAndMonth(int $day, int $month, bool $isLeapMonth, ?int $year): string
    {
        return match ($month) {
            1 => __(':day Muharram', ['day' => $day]),
            2 => __(':day Safar', ['day' => $day]),
            3 => __(':day Rabi al-Awwal', ['day' => $day]),
            4 => __(':day Rabi al-Thani', ['day' => $day]),
            5 => __(':day Jumada al-Ula', ['day' => $day]),
            6 => __(':day Jumada al-Akhira', ['day' => $day]),
            7 => __(':day Rajab', ['day' => $day]),
            8 => __(':day Shaban', ['day' => $day]),
            9 => __(':day Ramadan', ['day' => $day]),
            10 => __(':day Shawwal', ['day' => $day]),
            11 => __(':day Dhu al-Qadah', ['day' => $day]),
            12 => __(':day Dhu al-Hijjah', ['day' => $day]),
        };
    }

    public function monthName(int $month, bool $isLeapMonth, ?int $year): string
    {
        return match ($month) {
            1 => __('Muharram'),
            2 => __('Safar'),
            3 => __('Rabi al-Awwal'),
            4 => __('Rabi al-Thani'),
            5 => __('Jumada al-Ula'),
            6 => __('Jumada al-Akhira'),
            7 => __('Rajab'),
            8 => __('Shaban'),
            9 => __('Ramadan'),
            10 => __('Shawwal'),
            11 => __('Dhu al-Qadah'),
            12 => __('Dhu al-Hijjah'),
        };
    }
}
