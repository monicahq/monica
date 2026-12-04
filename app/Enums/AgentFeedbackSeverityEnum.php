<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum AgentFeedbackSeverityEnum: string implements Translatable
{
    case BlocksTask = 'blocks_task';
    case NeedsWorkaround = 'needs_workaround';
    case Minor = 'minor';

    public function label(): string
    {
        return match ($this) {
            self::BlocksTask => 'Blocks the task',
            self::NeedsWorkaround => 'Needs a workaround',
            self::Minor => 'Minor',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::BlocksTask => 'danger',
            self::NeedsWorkaround => 'warning',
            self::Minor => 'neutral',
        };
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
