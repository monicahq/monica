<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\Api\Auth;

use App\Actions\AttemptLogin;
use App\Actions\CreateApiKey;
use App\Actions\DestroyApiKey;
use App\Actions\EndOAuthConnection;
use App\Actions\RevokeOAuthAccessToken;
use App\Actions\VerifyTwoFactorCode;
use App\Enums\MeasurementEnum;
use App\Helpers\Measurement;
use App\Helpers\TextSanitizer;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Laravel\Passport\AccessToken;

class LoginController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:255'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $user = new AttemptLogin(
                email: $validated['email'],
                password: $validated['password'],
                ip: $request->ip(),
                stateless: true,
            )->execute();
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => $exception->validator->errors()->first(),
            ], 401);
        }

        if (! $this->passesSecondFactor($user, $validated['code'] ?? null)) {
            return response()->json([
                'message' => __('That two-factor code is not valid.'),
            ], 401);
        }

        $token = new CreateApiKey(
            user: $user,
            name: $this->keyName($validated['device_name'] ?? null),
            scopes: ['*'],
        )->execute()->plainTextToken;

        return response()->json([
            'token' => $token,
            'expires_at' => null,
        ], 200);
    }

    public function destroy(Request $request): Response
    {
        $token = $request->user()->currentAccessToken();

        if ($token instanceof AccessToken) {
            $connection = $request->user()->oauthConnections()
                ->whereNull('ended_at')
                ->where('access_token_id', (string) $token->oauth_access_token_id)
                ->first();

            if ($connection === null) {
                new RevokeOAuthAccessToken(accessTokenId: (string) $token->oauth_access_token_id)->execute();

                return response()->noContent(204);
            }

            new EndOAuthConnection(user: $request->user(), connection: $connection)->execute();

            return response()->noContent(204);
        }

        new DestroyApiKey(
            user: $request->user(),
            apiKeyId: (int) $request->user()->currentAccessToken()->getKey(),
        )->execute();

        return response()->noContent(204);
    }

    private function passesSecondFactor(User $user, ?string $code): bool
    {
        if (! $user->usesTwoFactorAuthentication()) {
            return true;
        }

        if ($code === null || $code === '') {
            Measurement::count(MeasurementEnum::SignIn, ['method' => 'password', 'outcome' => 'refused']);

            return false;
        }

        $verified = new VerifyTwoFactorCode(user: $user, code: $code)->execute();

        Measurement::count(MeasurementEnum::SignIn, ['method' => 'password', 'outcome' => $verified ? 'accepted' : 'refused']);

        return $verified;
    }

    private function keyName(?string $deviceName): string
    {
        $deviceName = TextSanitizer::plainText((string) $deviceName);

        if ($deviceName === '') {
            return __('Unnamed integration');
        }

        return $deviceName;
    }
}
