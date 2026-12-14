<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum PossessionFieldKindEnum: string implements Translatable
{
    case Text = 'text';
    case Number = 'number';
    case Year = 'year';
    case Date = 'date';
    case Boolean = 'boolean';
    case Select = 'select';
    case Rating = 'rating';

    public const int MAX_RATING = 5;

    public const int MAX_YEAR = 9999;

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Text',
            self::Number => 'Number',
            self::Year => 'Year',
            self::Date => 'Date',
            self::Boolean => 'Yes or no',
            self::Select => 'Choice from a list',
            self::Rating => 'Rating from one to five',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
