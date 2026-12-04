<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

class PasskeyAvailability
{
    public const string NOT_SECURE = 'not_secure';

    public static function onThisInstance(): bool
    {
        return self::reason() === null;
    }

    public static function reason(): ?string
    {
        if (! self::isSecureContext()) {
            return self::NOT_SECURE;
        }

        return null;
    }

    private static function isSecureContext(): bool
    {
        return request()->secure();
    }
}
