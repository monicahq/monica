<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Security;

use App\Actions\DisconnectProviderFromUser;
use App\Enums\SsoProviderEnum;
use App\Http\Controllers\App\Auth\SsoController as AuthSsoController;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;
use Throwable;

class SsoController extends Controller
{
    public function redirect(Request $request): SymfonyRedirectResponse
    {
        $provider = SsoProviderEnum::from((string) $request->route()->parameter('provider'));

        try {
            $response = Socialite::driver($provider->value)->redirect();
        } catch (Throwable) {
            return redirect()->route('settings.security.index')->withFragment('providers')
                ->withErrors(['provider' => __('That did not work. Try again, or sign in another way.')]);
        }

        $request->session()->put(AuthSsoController::CONNECT_INTENT, true);

        return $response;
    }

    public function destroy(Request $request): RedirectResponse
    {
        try {
            new DisconnectProviderFromUser(
                user: $request->user(),
                provider: SsoProviderEnum::from((string) $request->route()->parameter('provider')),
            )->execute();
        } catch (ValidationException $exception) {
            return redirect()->route('settings.security.index')->withFragment('providers')
                ->withErrors(['provider' => $exception->getMessage()]);
        }

        return redirect()->route('settings.security.index')->withFragment('providers')
            ->with('status', __('That provider no longer signs you in.'));
    }
}
