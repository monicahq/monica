<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Auth;

use App\Actions\ConsumeMagicLink;
use App\Actions\CreateMagicLink;
use App\Enums\SignInMethodEnum;
use App\Http\Controllers\Controller;
use App\ViewModels\Auth\MagicLinkViewModel;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MagicLinkController extends Controller
{
    public function new(): View
    {
        return view('app.auth.request-magic-link', [
            'viewModel' => new MagicLinkViewModel,
        ]);
    }

    public function create(Request $request): View
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'disposable_email'],
        ]);

        try {
            new CreateMagicLink(email: $validated['email'], remember: $request->boolean('remember'))->execute();
        } catch (ModelNotFoundException) {
            // An unknown address gets the same answer, so the screen never says who has an account.
        }

        return view('app.auth.magic-link-sent', [
            'viewModel' => new MagicLinkViewModel,
        ]);
    }

    public function show(Request $request): RedirectResponse
    {
        try {
            $user = new ConsumeMagicLink(
                token: (string) $request->route()->parameter('token'),
                ip: $request->ip(),
            )->execute();
        } catch (ModelNotFoundException) {
            return redirect()->route('auth.magicLink.new')
                ->withErrors(['email' => __('That link no longer works. Ask for another one.')]);
        }

        // The address is signed, so the choice made when asking for the link cannot be changed in
        // the email. A link sent before the box existed carries none and keeps remembering.
        $remember = $request->boolean('remember', true);

        if ($user->usesTwoFactorAuthentication()) {
            $request->session()->put('twoFactor.user.id', $user->id);
            $request->session()->put('twoFactor.remember', $remember);
            $request->session()->put('twoFactor.signInMethod', SignInMethodEnum::EmailLink->value);

            return redirect()->route('auth.twoFactor.new');
        }

        Auth::guard('web')->login($user, remember: $remember);

        $request->session()->regenerate();

        return redirect()->intended(route('home.index'));
    }
}
