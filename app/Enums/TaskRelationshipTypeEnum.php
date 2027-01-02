<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

/**
 * How two tasks relate. `BlockedBy` is `Blocks` read from the other side: it is accepted and
 * returned, and never stored.
 */
enum TaskRelationshipTypeEnum: string
{
    case RelatesTo = 'relates_to';

    case Blocks = 'blocks';

    case BlockedBy = 'blocked_by';

    public function seenFromTheOtherSide(): self
    {
        return match ($this) {
            self::RelatesTo => self::RelatesTo,
            self::Blocks => self::BlockedBy,
            self::BlockedBy => self::Blocks,
        };
    }
}
