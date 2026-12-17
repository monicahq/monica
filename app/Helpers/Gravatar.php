<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class Gravatar
{
    private const string NONE = 'none';

    /** @return array{body: string, type: string}|null */
    public static function picture(string $email): ?array
    {
        $hash = hash('sha256', mb_strtolower(trim($email)));
        $key = "gravatar:{$hash}";

        $cached = Cache::get($key);

        if ($cached === self::NONE) {
            return null;
        }

        if (is_array($cached)) {
            return ['body' => base64_decode($cached['body']), 'type' => $cached['type']];
        }

        try {
            $response = Http::connectTimeout(3)
                ->timeout(3)
                ->get("https://gravatar.com/avatar/{$hash}", ['s' => 256, 'd' => '404']);
        } catch (ConnectionException) {
            return null;
        }

        if ($response->notFound()) {
            Cache::put($key, self::NONE, now()->addDay());

            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $picture = ['body' => $response->body(), 'type' => $response->header('Content-Type') ?: 'image/jpeg'];

        Cache::put($key, ['body' => base64_encode($picture['body']), 'type' => $picture['type']], now()->addWeek());

        return $picture;
    }
}
