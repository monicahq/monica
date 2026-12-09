<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use App\Models\ContactRhythm;
use Override;

enum KeepInTouchLaneEnum: string implements Translatable
{
    case Undecided = 'undecided';
    case Weekly = 'weekly';
    case Fortnightly = 'fortnightly';
    case Monthly = 'monthly';
    case Quarterly = 'quarterly';
    case HalfYearly = 'half_yearly';
    case Yearly = 'yearly';
    case Days = 'days';

    public static function fromRhythm(?ContactRhythm $rhythm): self
    {
        if ($rhythm === null) {
            return self::Undecided;
        }

        return self::from($rhythm->frequency->value);
    }

    public function frequency(): ?RhythmFrequencyEnum
    {
        if ($this === self::Undecided) {
            return null;
        }

        return RhythmFrequencyEnum::from($this->value);
    }

    /**
     * Whether a card may be put in this lane from the board. A number of days of one's own is chosen
     * on the contact page, where the number can be typed.
     */
    public function acceptsCards(): bool
    {
        return $this !== self::Days;
    }

    public function label(): string
    {
        return match ($this) {
            self::Undecided => 'Not decided yet',
            self::Days => 'Another rhythm',
            default => $this->frequency()?->label() ?? '',
        };
    }

    public function line(): ?string
    {
        return match ($this) {
            self::Undecided => 'Nobody has chosen for them. Nothing is suggested.',
            self::Days => 'A number of days of your own, set on their page.',
            default => null,
        };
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
        return array_values(array_filter([$this->label(), $this->line()]));
    }
}
