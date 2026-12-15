<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\SuppliedValueListItem;
use Override;

enum CurrencyEnum: string implements SuppliedValueListItem
{
    case UsDollar = 'usd';
    case Euro = 'eur';
    case PoundSterling = 'gbp';
    case CanadianDollar = 'cad';
    case AustralianDollar = 'aud';
    case SwissFranc = 'chf';
    case JapaneseYen = 'jpy';
    case BrazilianReal = 'brl';
    case IndianRupee = 'inr';
    case ChineseYuan = 'cny';

    #[Override]
    public function label(): string
    {
        return match ($this) {
            self::UsDollar => 'US dollar (USD)',
            self::Euro => 'Euro (EUR)',
            self::PoundSterling => 'Pound sterling (GBP)',
            self::CanadianDollar => 'Canadian dollar (CAD)',
            self::AustralianDollar => 'Australian dollar (AUD)',
            self::SwissFranc => 'Swiss franc (CHF)',
            self::JapaneseYen => 'Japanese yen (JPY)',
            self::BrazilianReal => 'Brazilian real (BRL)',
            self::IndianRupee => 'Indian rupee (INR)',
            self::ChineseYuan => 'Chinese yuan (CNY)',
        };
    }

    public function code(): string
    {
        return mb_strtoupper($this->value);
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
