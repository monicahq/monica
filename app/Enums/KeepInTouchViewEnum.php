<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

enum KeepInTouchViewEnum: string
{
    case NeedsAttention = 'needs_attention';
    case Upcoming = 'upcoming';
    case All = 'all';

    public function routeName(): string
    {
        return match ($this) {
            self::NeedsAttention => 'vaults.dashboard.keepInTouch',
            self::Upcoming => 'vaults.dashboard.keepInTouch.upcoming',
            self::All => 'vaults.dashboard.keepInTouch.all',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
