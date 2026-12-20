<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\NumberFormatEnum;
use App\Models\Possession;
use App\Models\User;
use Money\Currencies\ISOCurrencies;
use Money\Currency;
use Money\Exception\UnknownCurrencyException;
use NumberFormatter;

/**
 * The declared value of a possession as somebody reads it: the language places the currency symbol,
 * the person's number format picks the separators. Amounts in different currencies are never added.
 */
class PossessionValueFormatter
{
    /**
     * Enough decimals to add amounts in any currency of ISO 4217 without losing a minor unit.
     */
    private const int SUM_SCALE = 4;

    public function __construct(private readonly User $user) {}

    /**
     * An amount that may carry a fraction, such as a price paid: written whole when it is a round
     * number, otherwise with every minor unit of its currency (two for the euro, none for the yen,
     * three for the Kuwaiti dinar).
     */
    public function formatExact(?string $amount, ?string $currency): string
    {
        if ($amount === null || $currency === null) {
            return '—';
        }

        $currency = mb_strtoupper($currency);
        $digits = $this->isWhole($amount) ? 0 : $this->minorUnitsOf($currency);

        return $this->currencyFormatter($digits)->formatCurrency((float) $amount, $currency) ?: '—';
    }

    /** @param  iterable<Possession>  $possessions */
    public function total(iterable $possessions): string
    {
        $sums = [];

        foreach ($possessions as $possession) {
            if ($possession->declared_value === null || $possession->declared_value_currency === null) {
                continue;
            }

            $currency = $possession->declared_value_currency;
            $sums[$currency] = bcadd($sums[$currency] ?? '0', $possession->declared_value, self::SUM_SCALE);
        }

        if ($sums === []) {
            return '—';
        }

        arsort($sums);

        return collect($sums)
            ->map(fn (string $sum, string $currency): string => $this->formatExact($sum, $currency))
            ->implode(__(', '));
    }

    private function isWhole(string $amount): bool
    {
        return bccomp($amount, bcadd($amount, '0', 0), self::SUM_SCALE) === 0;
    }

    /**
     * The decimals of a currency in ISO 4217. A code ISO 4217 does not know keeps two.
     */
    private function minorUnitsOf(string $currency): int
    {
        try {
            return new ISOCurrencies()->subunitFor(new Currency($currency));
        } catch (UnknownCurrencyException) {
            return 2;
        }
    }

    private function currencyFormatter(int $digits): NumberFormatter
    {
        $numberFormat = $this->user->number_format
            ?? NumberFormatEnum::tryFrom((string) AvailableLocales::details(app()->getLocale())['number_format'])
            ?? NumberFormatEnum::CommaAndDot;

        // A locale whose digits differ from the ones written everywhere else in
        // Monica names the numbering system to use, such as `latn` for Arabic.
        $numbers = AvailableLocales::details(app()->getLocale())['numbers'] ?? null;
        $locale = app()->getLocale().(is_string($numbers) ? '@numbers='.$numbers : '');

        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        $formatter->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, $digits);
        $formatter->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, $digits);
        $formatter->setSymbol(NumberFormatter::MONETARY_GROUPING_SEPARATOR_SYMBOL, $numberFormat->thousandsSeparator());
        $formatter->setSymbol(NumberFormatter::MONETARY_SEPARATOR_SYMBOL, $numberFormat->decimalSeparator());

        return $formatter;
    }
}
