<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Models\ReminderOccurrence;
use Carbon\CarbonImmutable;

enum ReminderOccurrenceCategoryEnum: string
{
    case Upcoming = 'upcoming';
    case Today = 'today';
    case Overdue = 'overdue';

    public const int UPCOMING_DAYS = 7;

    public static function for(ReminderOccurrence $occurrence, CarbonImmutable $today): self
    {
        $day = $occurrence->local_date->toDateString();
        $now = $today->toDateString();

        if ($day > $now) {
            return self::Upcoming;
        }

        if ($day === $now) {
            return self::Today;
        }

        return self::Overdue;
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
