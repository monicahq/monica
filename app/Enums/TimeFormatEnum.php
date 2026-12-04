<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Carbon\CarbonInterface;
use Override;

enum TimeFormatEnum: string implements Translatable
{
    case TwentyFourHour = '24';
    case TwelveHour = '12';

    public function label(): string
    {
        return match ($this) {
            self::TwentyFourHour => '24-hour',
            self::TwelveHour => '12-hour',
        };
    }

    public function example(): string
    {
        return $this->format(now()->setTime(14, 0));
    }

    public function format(CarbonInterface $time): string
    {
        return match ($this) {
            self::TwentyFourHour => $time->format('H:i'),
            self::TwelveHour => $time->format('g:i A'),
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
