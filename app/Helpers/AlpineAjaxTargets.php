<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use Illuminate\Http\Request;

class AlpineAjaxTargets
{
    /**
     * The ids of the elements an Alpine Ajax request will replace, read from the X-Alpine-Target
     * header. Empty for an ordinary request, which wants the whole page.
     *
     * @return list<string>
     */
    public static function from(Request $request): array
    {
        if (! $request->hasHeader('X-Alpine-Request')) {
            return [];
        }

        return array_values(array_filter(explode(' ', (string) $request->header('X-Alpine-Target', ''))));
    }
}
