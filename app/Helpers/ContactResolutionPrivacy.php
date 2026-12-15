<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use Illuminate\Http\Request;
use Sentry\Event;

class ContactResolutionPrivacy
{
    public static function protects(Request $request): bool
    {
        if ($request->is('api/vaults/*/contacts/resolve', 'api/v1/vaults/*/contacts/resolve')) {
            return true;
        }

        if (! $request->is('mcp')) {
            return false;
        }

        $input = $request->json()->all();
        $calls = array_is_list($input) ? $input : [$input];

        foreach ($calls as $call) {
            if (is_array($call) && data_get($call, 'params.name') === 'resolve-contact') {
                return true;
            }
        }

        return str_contains($request->getContent(), '"resolve-contact"');
    }

    public static function filterSentry(Event $event): ?Event
    {
        return app()->bound('request') && self::protects(request()) ? null : $event;
    }
}
