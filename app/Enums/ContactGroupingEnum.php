<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum ContactGroupingEnum: string implements Translatable
{
    case Everyone = 'all';

    case Favourites = 'favourites';

    case NamesOnly = 'names-only';

    public function label(): string
    {
        return match ($this) {
            self::Everyone => 'Everybody',
            self::Favourites => 'Favourites',
            self::NamesOnly => 'Partial contacts',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Everyone => 'people',
            self::Favourites => 'star',
            self::NamesOnly => 'profile',
        };
    }

    public static function fromValueOrEveryone(?string $value): self
    {
        return self::tryFrom((string) $value) ?? self::Everyone;
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
