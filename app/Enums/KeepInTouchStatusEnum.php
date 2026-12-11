<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

enum KeepInTouchStatusEnum: string
{
    case Disabled = 'disabled';
    case Snoozed = 'snoozed';
    case Upcoming = 'upcoming';
    case DueToday = 'due_today';
    case Overdue = 'overdue';

    public function needsAttention(): bool
    {
        return $this === self::DueToday || $this === self::Overdue;
    }
}
