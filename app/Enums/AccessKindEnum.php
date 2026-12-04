<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum AccessKindEnum: string implements Translatable
{
    case Lifetime = 'lifetime';
    case Subscription = 'subscription';
    case Granted = 'granted';

    public function label(): string
    {
        return match ($this) {
            self::Lifetime => 'Lifetime access',
            self::Subscription => 'Subscription',
            self::Granted => 'Granted by us',
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
