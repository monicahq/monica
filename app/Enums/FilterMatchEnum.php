<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

/**
 * Whether every child of a group has to hold, or one of them is enough.
 */
enum FilterMatchEnum: string implements Translatable
{
    case All = 'all';

    case Any = 'any';

    public function label(): string
    {
        return match ($this) {
            self::All => 'all of these',
            self::Any => 'any of these',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
