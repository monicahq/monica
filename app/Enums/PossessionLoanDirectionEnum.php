<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum PossessionLoanDirectionEnum: string implements Translatable
{
    case Lent = 'lent';
    case Borrowed = 'borrowed';

    public function label(): string
    {
        return match ($this) {
            self::Lent => 'Lent out',
            self::Borrowed => 'Borrowed in',
        };
    }

    public function verb(): string
    {
        return match ($this) {
            self::Lent => 'Lent to',
            self::Borrowed => 'Borrowed from',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label(), $this->verb()];
    }
}
