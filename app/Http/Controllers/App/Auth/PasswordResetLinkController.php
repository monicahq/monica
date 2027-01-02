<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Auth;

use App\Http\Controllers\Controller;
use App\Rules\Turnstile;
use App\ViewModels\Auth\PasswordResetViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function new(): View
    {
        return view('app.auth.forgot-password', [
            'viewModel' => new PasswordResetViewModel,
        ]);
    }

    public function create(Request $request): RedirectResponse
    {
        $rules = [
            'email' => ['required', 'string', 'email', 'max:255'],
        ];

        if (config('turnstile.enabled')) {
            $rules['cf-turnstile-response'] = ['required', new Turnstile];
        }

        $validated = $request->validate($rules);

        // Every outcome, the throttled one included, answers alike so the form never reveals which addresses have an account.
        Password::sendResetLink(['email' => mb_strtolower($validated['email'])]);

        return back()->with('status', __('If that address has an account, a link to choose a new password is on its way.'));
    }
}
