<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum PossessionValuationConfidenceEnum: string implements Translatable
{
    case Unknown = 'unknown';
    case Certain = 'certain';
    case Probable = 'probable';
    case Uncertain = 'uncertain';

    public function label(): string
    {
        return match ($this) {
            self::Unknown => 'Unknown',
            self::Certain => 'Certain',
            self::Probable => 'Probable',
            self::Uncertain => 'Uncertain',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
