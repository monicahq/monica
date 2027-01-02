<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\GettingStarted;

use App\Actions\UpdateGettingStartedGuideMinimization;
use App\Actions\UpdateGettingStartedGuideVisibility;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GettingStartedGuideController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'is_minimized' => ['required', 'boolean'],
        ]);

        new UpdateGettingStartedGuideMinimization(
            user: $request->user(),
            isMinimized: $request->boolean('is_minimized'),
        )->execute();

        return redirect()->back();
    }

    public function destroy(Request $request): RedirectResponse
    {
        new UpdateGettingStartedGuideVisibility(
            user: $request->user(),
            showsGuide: false,
        )->execute();

        return redirect()->back()
            ->with('status', __('The getting started guide is hidden.'))
            ->with('status_description', __('You can show it again from Preferences, in your settings.'));
    }
}
