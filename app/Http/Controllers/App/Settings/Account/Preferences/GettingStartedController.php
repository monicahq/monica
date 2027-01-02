<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Preferences;

use App\Actions\UpdateGettingStartedGuideVisibility;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GettingStartedController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'shows_getting_started_guide' => ['required', 'boolean'],
        ]);

        $showsGuide = $request->boolean('shows_getting_started_guide');

        new UpdateGettingStartedGuideVisibility(
            user: $request->user(),
            showsGuide: $showsGuide,
        )->execute();

        return redirect()->route('settings.preferences.index')
            ->with('status', $showsGuide ? __('The getting started guide is shown.') : __('The getting started guide is hidden.'));
    }
}
