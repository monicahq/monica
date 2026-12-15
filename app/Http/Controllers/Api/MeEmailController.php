<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api;

use App\Actions\ConfirmPassword;
use App\Actions\UpdateUserProfile;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MeEmailController extends Controller
{
    /**
     * Change the address the person signs in with. The web asks for a fresh confirmation held in the
     * session; a token has no session, so the current password travels with the request instead.
     */
    public function update(Request $request): JsonResponse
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

        $validated = $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email:rfc,filter', 'max:255', Rule::unique('users')->ignore($user->id)],
        ]);

        new UpdateUserProfile(
            user: $user,
            firstName: $user->first_name,
            lastName: $user->last_name,
            email: $validated['email'],
        )->execute();

        return new UserResource($user->refresh())->response()->setStatusCode(200);
    }
}
