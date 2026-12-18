<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum ReminderCadenceEnum: string implements Translatable
{
    case Once = 'once';
    case Weekly = 'weekly';
    case Monthly = 'monthly';
    case Yearly = 'yearly';

    public function label(): string
    {
        return match ($this) {
            self::Once => 'once and no more',
            self::Weekly => 'every week',
            self::Monthly => 'every month',
            self::Yearly => 'every year',
        };
    }

    public function wording(int $interval): string
    {
        if ($interval === 0) {
            return '';
        }

        return match ($this) {
            self::Once => __('One time'),
            self::Weekly => trans_choice('{1}Every week|Every :count weeks', $interval),
            self::Monthly => trans_choice('{1}Every month|Every :count months', $interval),
            self::Yearly => trans_choice('{1}Every year|Every :count years', $interval),
        };
    }

    public function recurs(): bool
    {
        return $this !== self::Once;
    }

    /** A date in another calendar comes round once a year in that calendar, never on a week or a month of ours. */
    public function suits(CalendarSystemEnum $calendar): bool
    {
        return $calendar->isGregorian() || $this === self::Once || $this === self::Yearly;
    }

    /** @return list<self> */
    public static function recurring(): array
    {
        return array_values(array_filter(self::cases(), fn (self $case): bool => $case->recurs()));
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
