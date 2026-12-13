<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\DateFormatEnum;
use App\Enums\DatePrecisionEnum;
use App\Models\Contact;
use App\Models\FieldValue;
use App\Models\User;
use Carbon\CarbonImmutable;

/**
 * The date of a death as far as it is known: any of its day, month and year may be missing, and it is
 * stored, checked, compared with the birthday and written from those parts alone.
 */
class DeathDate
{
    public function __construct(
        public readonly ?int $day,
        public readonly ?int $month,
        public readonly ?int $year,
    ) {}

    public static function of(Contact $contact): self
    {
        $date = $contact->deceased_on;

        if ($date === null) {
            return new self(day: null, month: null, year: null);
        }

        $year = $contact->deceased_year_is_unknown ? null : $date->year;

        return match ($contact->deceased_date_precision) {
            DatePrecisionEnum::Month => new self(day: null, month: $date->month, year: $year),
            DatePrecisionEnum::Year => new self(day: null, month: null, year: $year),
            default => new self(day: $date->day, month: $date->month, year: $year),
        };
    }

    public function isUnknown(): bool
    {
        return $this->day === null && $this->month === null && $this->year === null;
    }

    public function hasYear(): bool
    {
        return $this->year !== null;
    }

    public function hasDayAndMonth(): bool
    {
        return $this->day !== null && $this->month !== null;
    }

    /**
     * Why this date cannot be recorded, or null when it can. A part left out is never refused for
     * being unknown, only for contradicting the parts that are known.
     */
    public function refusal(?FieldValue $birthday, CarbonImmutable $today): ?string
    {
        if (($this->day !== null && ($this->day < 1 || $this->day > 31))
            || ($this->month !== null && ($this->month < 1 || $this->month > 12))
            || ($this->year !== null && ($this->year < 1000 || $this->year > 9999))) {
            return __('This is not a date.');
        }

        if ($this->day !== null && $this->month === null) {
            return __('Choose a month to go with the day.');
        }

        if ($this->month !== null && $this->day === null && $this->year === null) {
            return __('Add a year to go with the month.');
        }

        if ($this->day !== null && $this->month !== null) {
            $daysInMonth = CarbonImmutable::create($this->year ?? 2024, $this->month)->daysInMonth;

            if ($this->day > $daysInMonth) {
                return trans_choice(':month has :count day.|:month has :count days.', $daysInMonth, [
                    'month' => DateFormatEnum::write(CarbonImmutable::create(2024, $this->month), 'F'),
                ]);
            }
        }

        if ($this->year === null) {
            return null;
        }

        $earliest = CarbonImmutable::create($this->year, $this->month ?? 1, $this->day ?? 1);

        if ($earliest->toDateString() > $today->toDateString()) {
            return __('The date of death cannot be in the future.');
        }

        if ($this->isBeforeBirth($birthday)) {
            return __('The date of death cannot be before the date of birth.');
        }

        return null;
    }

    /** @return array{deceased_on: string|null, deceased_date_precision: DatePrecisionEnum|null, deceased_year_is_unknown: bool} */
    public function columns(): array
    {
        $date = $this->date();

        return [
            'deceased_on' => $date?->toDateString(),
            'deceased_date_precision' => $this->precision(),
            'deceased_year_is_unknown' => ! $this->isUnknown() && $this->year === null,
        ];
    }

    public function precision(): ?DatePrecisionEnum
    {
        return match (true) {
            $this->isUnknown() => null,
            $this->day !== null => DatePrecisionEnum::Day,
            $this->month !== null => DatePrecisionEnum::Month,
            default => DatePrecisionEnum::Year,
        };
    }

    /**
     * The date to store or to hand to a life event: the year falls back to the placeholder a
     * birthday without a year uses, and a missing month or day to the first one.
     */
    public function date(): ?CarbonImmutable
    {
        if ($this->isUnknown()) {
            return null;
        }

        return CarbonImmutable::create($this->year ?? FieldValue::PLACEHOLDER_YEAR, $this->month ?? 1, $this->day ?? 1);
    }

    public function ageAt(?FieldValue $birthday): ?int
    {
        if ($birthday === null || $birthday->year_is_unknown || $birthday->value_date === null || $this->year === null) {
            return null;
        }

        if ($this->hasDayAndMonth() && ! $birthday->month_is_unknown) {
            return new Birthday(value: $birthday, today: CarbonImmutable::create($this->year, $this->month, $this->day))->age();
        }

        $born = $birthday->value_date;
        $beforeBirthday = $this->month !== null && ! $birthday->month_is_unknown && $this->month < $born->month;
        $age = $this->year - $born->year - (int) $beforeBirthday;

        return $age >= 0 ? $age : null;
    }

    public function years(?FieldValue $birthday): ?string
    {
        if ($birthday === null || $birthday->year_is_unknown || $birthday->value_date === null || $this->year === null) {
            return null;
        }

        return sprintf('%d–%d', $birthday->value_date->year, $this->year);
    }

    public static function mark(Contact $contact): ?string
    {
        if (! $contact->is_deceased) {
            return null;
        }

        $years = self::of($contact)->years($contact->birthday);

        return $years === null ? __('Deceased') : __('Deceased · :years', ['years' => $years]);
    }

    public function words(User $user): ?string
    {
        $date = $this->date();

        if ($date === null) {
            return null;
        }

        if ($this->year === null) {
            return __(':date, year unknown', ['date' => DateFormatEnum::write($date, 'j F')]);
        }

        $format = $user->date_format->value
            ?? (string) AvailableLocales::details(app()->getLocale())['date_format'];

        return match ($this->precision()) {
            DatePrecisionEnum::Month => DateFormatEnum::write($date, 'F Y'),
            DatePrecisionEnum::Year => (string) $this->year,
            default => DateFormatEnum::write($date, $format),
        };
    }

    private function isBeforeBirth(?FieldValue $birthday): bool
    {
        if ($birthday === null || $birthday->year_is_unknown || $birthday->value_date === null || $this->year === null) {
            return false;
        }

        $born = $birthday->value_date;

        if ($this->year !== $born->year || $birthday->month_is_unknown) {
            return $this->year < $born->year;
        }

        if ($this->month === null || $this->month !== $born->month) {
            return $this->month !== null && $this->month < $born->month;
        }

        return $this->day !== null && $this->day < $born->day;
    }
}
