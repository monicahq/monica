<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum RhythmFrequencyEnum: string implements Translatable
{
    case Weekly = 'weekly';
    case Fortnightly = 'fortnightly';
    case Monthly = 'monthly';
    case Quarterly = 'quarterly';
    case HalfYearly = 'half_yearly';
    case Yearly = 'yearly';
    case Days = 'days';

    public const int MAXIMUM_DAYS = 3650;

    /** @return array{0: int, 1: RhythmUnitEnum} */
    public function interval(int $days = 1): array
    {
        return match ($this) {
            self::Weekly => [1, RhythmUnitEnum::Week],
            self::Fortnightly => [2, RhythmUnitEnum::Week],
            self::Monthly => [1, RhythmUnitEnum::Month],
            self::Quarterly => [3, RhythmUnitEnum::Month],
            self::HalfYearly => [6, RhythmUnitEnum::Month],
            self::Yearly => [1, RhythmUnitEnum::Year],
            self::Days => [$days, RhythmUnitEnum::Day],
        };
    }

    public static function fromInterval(int $count, RhythmUnitEnum $unit): self
    {
        foreach (self::cases() as $frequency) {
            if ($frequency !== self::Days && $frequency->interval() === [$count, $unit]) {
                return $frequency;
            }
        }

        return self::Days;
    }

    public function label(): string
    {
        return match ($this) {
            self::Weekly => 'Every week',
            self::Fortnightly => 'Every two weeks',
            self::Monthly => 'Every month',
            self::Quarterly => 'Every three months',
            self::HalfYearly => 'Every six months',
            self::Yearly => 'Every year',
            self::Days => 'Every number of days',
        };
    }

    /**
     * The choice as the reader sees it, with the number of days when it is one of its own.
     */
    public function wording(int $days): string
    {
        if ($this === self::Days) {
            return trans_choice('Every :count day|Every :count days', $days);
        }

        return __($this->label());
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
