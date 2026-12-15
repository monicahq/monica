<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

class StorageSize
{
    /** @var list<string> */
    private const array UNITS = ['B', 'KB', 'MB', 'GB', 'TB'];

    public static function readable(int $bytes): string
    {
        $unit = 0;
        $size = (float) $bytes;

        while ($size >= 1024 && $unit < count(self::UNITS) - 1) {
            $size /= 1024;
            $unit++;
        }

        return $unit === 0
            ? $bytes.' '.self::UNITS[0]
            : round($size, 1).' '.self::UNITS[$unit];
    }
}
