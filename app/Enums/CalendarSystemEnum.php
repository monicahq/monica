<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\CalendarSystem;
use App\Contracts\Translatable;
use App\Helpers\ChineseCalendar;
use App\Helpers\GregorianCalendar;
use App\Helpers\HebrewCalendar;
use App\Helpers\IslamicCivilCalendar;
use App\Helpers\KoreanCalendar;
use App\Helpers\PersianCalendar;
use App\Helpers\UmmAlQuraCalendar;
use Override;

enum CalendarSystemEnum: string implements Translatable
{
    case Gregorian = 'gregorian';
    case Chinese = 'chinese';
    case Korean = 'dangi';
    case Hebrew = 'hebrew';
    case IslamicCivil = 'islamic-civil';
    case IslamicUmmAlQura = 'islamic-umalqura';
    case Persian = 'persian';

    public function system(): CalendarSystem
    {
        return match ($this) {
            self::Gregorian => new GregorianCalendar,
            self::Chinese => new ChineseCalendar,
            self::Korean => new KoreanCalendar,
            self::Hebrew => new HebrewCalendar,
            self::IslamicCivil => new IslamicCivilCalendar,
            self::IslamicUmmAlQura => new UmmAlQuraCalendar,
            self::Persian => new PersianCalendar,
        };
    }

    /**
     * The first and the last year a date may be written in, numbered as the calendar numbers them.
     *
     * @return array{int, int}
     */
    public function coveredYears(): array
    {
        [$first, $last] = $this->system()->supportedRange();

        return [
            (int) $this->system()->fromGregorian($first)?->year,
            (int) $this->system()->fromGregorian($last)?->year,
        ];
    }

    public function label(): string
    {
        return match ($this) {
            self::Gregorian => 'Gregorian calendar',
            self::Chinese => 'Chinese calendar',
            self::Korean => 'Korean calendar',
            self::Hebrew => 'Hebrew calendar',
            self::IslamicCivil => 'Islamic calendar (civil)',
            self::IslamicUmmAlQura => 'Islamic calendar (Umm al-Qura)',
            self::Persian => 'Persian calendar',
        };
    }

    /** The years the calendar counts, as a birthday counted in them names them. */
    public function yearsName(): string
    {
        return match ($this) {
            self::Gregorian => 'Gregorian years',
            self::Chinese => 'Chinese years',
            self::Korean => 'Korean years',
            self::Hebrew => 'Hebrew years',
            self::IslamicCivil, self::IslamicUmmAlQura => 'Hijri years',
            self::Persian => 'Persian years',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label(), $this->yearsName()];
    }

    public function isGregorian(): bool
    {
        return $this === self::Gregorian;
    }

    /** @return list<string> */
    public static function otherThanGregorian(): array
    {
        return array_values(array_map(
            fn (self $calendar): string => $calendar->value,
            array_filter(self::cases(), fn (self $calendar): bool => ! $calendar->isGregorian()),
        ));
    }
}
