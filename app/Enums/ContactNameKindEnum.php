<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum ContactNameKindEnum: string implements Translatable
{
    case Written = 'written';
    case Transliteration = 'transliteration';
    case Phonetic = 'phonetic';

    public function label(): string
    {
        return match ($this) {
            self::Written => 'Written form',
            self::Transliteration => 'Transliteration',
            self::Phonetic => 'Pronunciation',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
