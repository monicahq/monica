<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\CurrencyEnum;
use App\Enums\ValueListEnum;
use App\Models\ValueListItem;
use Illuminate\Validation\ValidationException;
use Money\Currencies\ISOCurrencies;
use Money\Currency;
use ResourceBundle;

/**
 * The currencies of ISO 4217 an amount can be counted in, named in a language, and the ones an account
 * offers: the active values of its Currencies list. Amounts store a currency as its lower case code.
 */
class CurrencyCodes
{
    /**
     * XTS is reserved for testing and XXX means no currency at all, so neither can count an amount.
     */
    private const array NOT_A_CURRENCY = ['XTS', 'XXX'];

    /** @var array<string, array<string, string>> */
    private static array $namesByLocale = [];

    /** @return list<string> */
    public static function known(): array
    {
        return once(fn (): array => collect(iterator_to_array(new ISOCurrencies, false))
            ->map(fn (Currency $currency): string => $currency->getCode())
            ->reject(fn (string $code): bool => in_array($code, self::NOT_A_CURRENCY, true))
            ->values()
            ->all());
    }

    /** @return array<string, string> */
    public static function all(string $locale): array
    {
        if (array_key_exists($locale, self::$namesByLocale)) {
            return self::$namesByLocale[$locale];
        }

        $bundle = ResourceBundle::create($locale, 'ICUDATA-curr')?->get('Currencies');
        $names = [];

        foreach (self::known() as $code) {
            $name = $bundle instanceof ResourceBundle ? $bundle->get($code)?->get(1) : null;
            $names[$code] = is_string($name) ? mb_ucfirst($name) : $code;
        }

        $collator = LocaleCollation::getCollator($locale);
        uasort($names, fn (string $a, string $b): int => (int) $collator->compare($a, $b));

        return self::$namesByLocale[$locale] = $names;
    }

    public static function nameOf(string $code, string $locale): ?string
    {
        return self::all($locale)[mb_strtoupper($code)] ?? null;
    }

    /**
     * The codes an account offers, in the order of its list. The code a record already holds is
     * added at the end, so editing that record never forces another currency on it.
     *
     * @return list<string>
     */
    public static function offeredTo(int $accountId, ?string $kept = null): array
    {
        $codes = ValueListItem::query()
            ->where('account_id', $accountId)
            ->whereRelation('valueList', 'key', ValueListEnum::Currencies->value)
            ->where('is_active', true)
            ->orderBy('position')
            ->get()
            ->map(fn (ValueListItem $item): ?string => $item->currencyCode())
            ->filter()
            ->map(fn (string $code): string => mb_strtolower($code))
            ->unique()
            ->values()
            ->all();

        $kept = $kept === null ? null : mb_strtolower($kept);

        if ($kept !== null && ! in_array($kept, $codes, true)) {
            $codes[] = $kept;
        }

        return $codes;
    }

    /**
     * The code an amount is stored with, or a refusal on the field when the account does not offer it.
     */
    public static function takeOffered(int $accountId, ?string $code, ?string $kept, string $field): ?string
    {
        $code = mb_strtolower(mb_trim((string) $code));

        if ($code === '') {
            return null;
        }

        if (! in_array($code, self::offeredTo($accountId, $kept), true)) {
            throw ValidationException::withMessages([$field => __('Pick one of the currencies of your Currencies list.')]);
        }

        return $code;
    }

    /** @return list<array{value: string, code: string, name: ?string}> */
    public static function pickerOptions(int $accountId, ?string $kept = null): array
    {
        $locale = app()->getLocale();

        return array_map(function (string $code) use ($locale): array {
            $upper = mb_strtoupper($code);
            $name = self::nameOf($code, $locale);

            return [
                'value' => $code,
                'code' => $upper,
                'name' => $name === $upper ? null : $name,
            ];
        }, self::offeredTo($accountId, $kept));
    }

    /**
     * How a currency reads in the current language: the wording of a supplied one, else its name
     * followed by its code.
     */
    public static function label(string $code): string
    {
        $code = mb_strtolower($code);
        $supplied = CurrencyEnum::tryFrom($code);
        $upper = mb_strtoupper($code);

        if ($supplied !== null) {
            return __($supplied->label());
        }

        return __(':currency (:code)', ['currency' => self::nameOf($code, app()->getLocale()) ?? $upper, 'code' => $upper]);
    }
}
