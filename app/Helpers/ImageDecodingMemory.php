<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

class ImageDecodingMemory
{
    private const int BYTES_PER_DECODED_PIXEL = 5;

    public static function isAvailableFor(int $pixels): bool
    {
        $limit = ini_parse_quantity((string) ini_get('memory_limit'));

        if ($limit < 1) {
            return true;
        }

        return $limit - memory_get_usage() > $pixels * self::BYTES_PER_DECODED_PIXEL;
    }
}
