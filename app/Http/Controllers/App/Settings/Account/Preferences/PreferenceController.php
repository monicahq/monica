<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Preferences;

use App\Actions\UpdatePreferences;
use App\Enums\DateFormatEnum;
use App\Enums\NumberFormatEnum;
use App\Enums\TimeFormatEnum;
use App\Helpers\AvailableLocales;
use App\Helpers\LocaleResolution;
use App\Http\Controllers\Controller;
use App\ViewModels\Settings\Account\Preferences\PreferencesViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PreferenceController extends Controller
{
    public function index(Request $request): View
    {
        return view('app.settings.account.preferences.index', [
            'viewModel' => new PreferencesViewModel(
                user: $request->user(),
            ),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'string', Rule::in(AvailableLocales::codes())],
            'time_format' => ['required', 'string', Rule::enum(TimeFormatEnum::class)],
            'date_format' => ['nullable', 'string', Rule::enum(DateFormatEnum::class)],
            'number_format' => ['nullable', 'string', Rule::enum(NumberFormatEnum::class)],
            'uses_readable_addresses' => ['required', 'boolean'],
            'uses_gravatar' => ['sometimes', 'boolean'],
        ]);

        new UpdatePreferences(
            user: $request->user(),
            locale: $validated['locale'],
            timeFormat: TimeFormatEnum::from($validated['time_format']),
            dateFormat: DateFormatEnum::tryFrom($validated['date_format'] ?? ''),
            numberFormat: NumberFormatEnum::tryFrom($validated['number_format'] ?? ''),
            usesReadableAddresses: $request->boolean('uses_readable_addresses'),
            usesGravatar: $request->boolean('uses_gravatar', $request->user()->uses_gravatar),
        )->execute();

        LocaleResolution::remember($validated['locale']);

        return redirect()->route('settings.preferences.index')
            ->with('status', __('Your preferences are saved.'))
            ->with('status_description', __('They follow you to every device you sign in from.'));
    }
}
