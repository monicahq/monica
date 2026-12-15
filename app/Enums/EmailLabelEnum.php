<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\SuppliedValueListItem;
use Override;

enum EmailLabelEnum: string implements SuppliedValueListItem
{
    case Home = 'home';
    case Personal = 'personal';
    case Work = 'work';
    case Other = 'other';
    case Custom = 'custom...';

    #[Override]
    public function label(): string
    {
        return match ($this) {
            self::Personal => 'Personal',
            self::Work => 'Work',
            self::Home => 'Home',
            self::Other => 'Other',
            self::Custom => 'Custom...',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
