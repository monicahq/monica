<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum DashboardSectionEnum: string implements Translatable
{
    case Attention = 'attention';
    case KeepInTouch = 'keep_in_touch';
    case Favourites = 'favourites';
    case RecentlyViewed = 'recently_viewed';

    public function label(): string
    {
        return match ($this) {
            self::Attention => 'Needs your attention',
            self::KeepInTouch => 'Keep in touch',
            self::Favourites => 'Favourite people',
            self::RecentlyViewed => 'Recently viewed',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
