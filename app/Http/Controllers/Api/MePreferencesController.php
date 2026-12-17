<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\UpdatePreferences;
use App\Enums\DateFormatEnum;
use App\Enums\NumberFormatEnum;
use App\Enums\TimeFormatEnum;
use App\Helpers\AvailableLocales;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MePreferencesController extends Controller
{
    /**
     * Change the language, the formats and the other preferences of the user the token belongs to, with the rules of the
     * Preferences screen. A field left out keeps the stored value, and a format sent as null follows
     * the language again. A person who never chose a language keeps none until they send one, so that
     * changing a format never switches the language they read the web in.
     */
    public function update(Request $request): UserResource
    {
        $user = $request->user();

        $validated = $request->validate([
            'locale' => ['sometimes', 'required', 'string', Rule::in(AvailableLocales::codes())],
            'time_format' => ['sometimes', 'required', 'string', Rule::enum(TimeFormatEnum::class)],
            'date_format' => ['sometimes', 'nullable', 'string', Rule::enum(DateFormatEnum::class)],
            'number_format' => ['sometimes', 'nullable', 'string', Rule::enum(NumberFormatEnum::class)],
            'uses_readable_addresses' => ['sometimes', 'required', 'boolean'],
            'uses_gravatar' => ['sometimes', 'required', 'boolean'],
        ]);

        new UpdatePreferences(
            user: $user,
            locale: $validated['locale'] ?? $user->locale,
            timeFormat: array_key_exists('time_format', $validated)
                ? TimeFormatEnum::from($validated['time_format'])
                : $user->time_format ?? TimeFormatEnum::TwentyFourHour,
            dateFormat: array_key_exists('date_format', $validated)
                ? DateFormatEnum::tryFrom($validated['date_format'] ?? '')
                : $user->date_format,
            numberFormat: array_key_exists('number_format', $validated)
                ? NumberFormatEnum::tryFrom($validated['number_format'] ?? '')
                : $user->number_format,
            usesReadableAddresses: array_key_exists('uses_readable_addresses', $validated)
                ? $request->boolean('uses_readable_addresses')
                : $user->uses_readable_addresses,
            usesGravatar: array_key_exists('uses_gravatar', $validated)
                ? $request->boolean('uses_gravatar')
                : $user->uses_gravatar,
        )->execute();

        return new UserResource($user->refresh());
    }
}
