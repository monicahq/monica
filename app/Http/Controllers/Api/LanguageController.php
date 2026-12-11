<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Helpers\AvailableLocales;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class LanguageController extends Controller
{
    /**
     * The languages the instance is translated into, in the order of the Language menu of the
     * Preferences screen, with the formats each one follows for somebody who has not picked their own.
     * The default is the language this request is answered in, which is the one a person who never
     * chose a language reads the API in.
     */
    public function index(): JsonResponse
    {
        // SetApiLocale has already written the language of the request here.
        $default = (string) config('app.locale');

        $languages = collect(AvailableLocales::all())
            ->map(fn (array $locale, string $code): array => [
                'code' => $code,
                'label' => (string) $locale['label'],
                'region' => (string) $locale['region'],
                'date_format' => (string) $locale['date_format'],
                'number_format' => (string) $locale['number_format'],
                'is_default' => $code === $default,
            ])
            ->sortByCollator('label')
            ->values();

        return response()->json(['data' => $languages->all()]);
    }
}
