<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\DateFormatEnum;
use App\Enums\DatePrecisionEnum;
use App\Helpers\CountedPhraseWordings;
use App\Models\User;
use Carbon\CarbonImmutable;

/**
 * Writes the days a life event lasted, for every timeline that shows one, and gives the forms what
 * they need to count those days while the dates are typed.
 */
class LifeEventPeriod
{
    public function __construct(
        private readonly User $user,
        private readonly CarbonImmutable $start,
        private readonly CarbonImmutable $end,
        private readonly DatePrecisionEnum $precision,
    ) {}

    /** The format without the year is only used when both days are in the same year. */
    public function dates(?string $formatWithoutYear = null): string
    {
        if ($this->precision === DatePrecisionEnum::Unknown) {
            return __('Date unknown');
        }

        if ($this->precision === DatePrecisionEnum::Day && $formatWithoutYear !== null && $this->start->year === $this->end->year) {
            return __(':start to :end', [
                'start' => DateFormatEnum::write($this->start, $formatWithoutYear),
                'end' => DateFormatEnum::write($this->end, $formatWithoutYear),
            ]);
        }

        return (string) new GroupPeriod($this->user)->between($this->start, $this->precision, $this->end, $this->precision);
    }

    public function dayCount(): ?string
    {
        if ($this->precision !== DatePrecisionEnum::Day) {
            return null;
        }

        return trans_choice(':count day|:count days', (int) $this->start->startOfDay()->diffInDays($this->end->startOfDay()) + 1);
    }

    public function label(?string $formatWithoutYear = null): string
    {
        return implode(' · ', array_filter([$this->dates($formatWithoutYear), $this->dayCount()]));
    }

    /**
     * What the life event panel and the group composer need to ask for the end date.
     *
     * @return array{endDate: string, isOffered: bool, locale: string, wordings: array<string, string>}
     */
    public static function projection(?string $endDate, bool $isOffered): array
    {
        return [
            'endDate' => (string) $endDate,
            'isOffered' => $isOffered,
            'locale' => str_replace('_', '-', app()->getLocale()),
            'wordings' => CountedPhraseWordings::of(':count calendar day|:count calendar days'),
        ];
    }
}
