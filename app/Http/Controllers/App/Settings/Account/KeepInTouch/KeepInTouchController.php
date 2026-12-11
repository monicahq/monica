<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\KeepInTouch;

use App\Actions\UpdateKeepInTouchDigest;
use App\Enums\KeepInTouchDigestEnum;
use App\Http\Controllers\Controller;
use App\ViewModels\Settings\Account\KeepInTouch\KeepInTouchViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KeepInTouchController extends Controller
{
    public function index(Request $request): View
    {
        return view('app.settings.account.keep-in-touch.index', [
            'viewModel' => new KeepInTouchViewModel(user: $request->user()),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'keep_in_touch_digest' => ['required', Rule::enum(KeepInTouchDigestEnum::class)],
        ]);

        $digest = KeepInTouchDigestEnum::from($validated['keep_in_touch_digest']);

        new UpdateKeepInTouchDigest(user: $request->user(), digest: $digest)->execute();

        return redirect()->route('settings.keepInTouch.index')
            ->with('status', $digest === KeepInTouchDigestEnum::Off
                ? __('No Keep in touch email will be sent.')
                : __('Your Keep in touch email is set.'));
    }
}
