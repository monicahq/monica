<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\ConfirmPassword;
use App\Actions\DestroyAccount;
use App\Actions\UpdateUserProfile;
use App\Exceptions\AccountDeletionFailed;
use App\Exceptions\ProviderUnreachable;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class MeController extends Controller
{
    public function show(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    public function update(Request $request): UserResource
    {
        $validated = $request->validate([
            'first_name' => ['sometimes', 'required', 'string', 'max:255'],
            'last_name' => ['sometimes', 'required', 'string', 'max:255'],
        ]);

        new UpdateUserProfile(
            user: $request->user(),
            firstName: $validated['first_name'] ?? $request->user()->first_name,
            lastName: $validated['last_name'] ?? $request->user()->last_name,
            email: $request->user()->email,
        )->execute();

        return new UserResource($request->user()->refresh());
    }

    /**
     * Delete the account the token belongs to, with everything in it and every token of the person.
     * The web asks for a fresh confirmation held in the session and for the email address typed out;
     * a token has no session, so the current password travels with the request instead.
     */
    public function destroy(Request $request): Response
    {
        $user = $request->user();

        if ($user->password === null) {
            throw ValidationException::withMessages([
                'password' => __('Your account has no password. Do this from Monica on the web, where you can confirm it is you with a passkey.'),
            ]);
        }

        $credentials = $request->validate([
            'password' => ['required', 'string', 'max:255'],
        ]);

        $confirmed = new ConfirmPassword(user: $user, password: $credentials['password'])->execute();

        if (! $confirmed) {
            throw ValidationException::withMessages([
                'password' => __('That is not the right password.'),
            ]);
        }

        try {
            new DestroyAccount(account: $user->account)->execute();
        } catch (AccountDeletionFailed|ProviderUnreachable $e) {
            throw ValidationException::withMessages(['account' => $e->getMessage()]);
        }

        return response()->noContent(204);
    }
}
