<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum GettingStartedSectionEnum: string implements Translatable
{
    case Discover = 'discover';
    case Personalize = 'personalize';

    public function label(): string
    {
        return match ($this) {
            self::Discover => 'Discover Monica',
            self::Personalize => 'Make Monica yours',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
