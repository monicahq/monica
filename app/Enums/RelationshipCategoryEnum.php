<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;

enum RelationshipCategoryEnum: string implements Translatable
{
    case Family = 'family';
    case Romantic = 'romantic';
    case Friendship = 'friendship';
    case Professional = 'professional';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Family => 'Family',
            self::Romantic => 'Romantic',
            self::Friendship => 'Friendship',
            self::Professional => 'Professional',
            self::Other => 'Other',
        };
    }

    /** @return list<string> */
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
