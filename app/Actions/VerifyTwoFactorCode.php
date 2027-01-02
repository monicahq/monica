<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Helpers\TextSanitizer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use PragmaRX\Google2FA\Google2FA;

/**
 * Check the code somebody typed at the two factor challenge, against the code their authenticator
 * app is showing, and failing that against their recovery codes. Five wrong codes in a row lock the
 * challenge for that person for a few minutes, whatever address the guesses come from.
 */
class VerifyTwoFactorCode
{
    private const int MAX_ATTEMPTS = 5;

    private const int DECAY_SECONDS = 300;

    private readonly string $code;

    public function __construct(
        private readonly User $user,
        string $code,
    ) {
        $this->code = TextSanitizer::plainText($code);
    }

    public function execute(): bool
    {
        $this->validate();

        if ($this->verifyTimedCode() || $this->verifyRecoveryCode()) {
            RateLimiter::clear($this->throttleKey());

            return true;
        }

        return false;
    }

    private function validate(): void
    {
        if (RateLimiter::hit($this->throttleKey(), self::DECAY_SECONDS) <= self::MAX_ATTEMPTS) {
            return;
        }

        throw ValidationException::withMessages([
            'code' => __('Too many sign-in attempts. Please try again in :seconds seconds.', [
                'seconds' => RateLimiter::availableIn($this->throttleKey()),
            ]),
        ]);
    }

    private function throttleKey(): string
    {
        return "two-factor:{$this->user->id}";
    }

    private function verifyTimedCode(): bool
    {
        if ($this->user->two_factor_secret === null) {
            return false;
        }

        if (! $this->user->usesAuthenticatorApp()) {
            return false;
        }

        return DB::transaction(function (): bool {
            $user = User::query()->lockForUpdate()->findOrFail($this->user->id);

            $timestep = new Google2FA()->verifyKeyNewer(
                $user->two_factor_secret,
                $this->code,
                $user->two_factor_last_timestep ?? 0,
            );

            if ($timestep === false) {
                return false;
            }

            $user->two_factor_last_timestep = $timestep;
            $user->save();

            return true;
        });
    }

    private function verifyRecoveryCode(): bool
    {
        return DB::transaction(function (): bool {
            $user = User::query()->lockForUpdate()->findOrFail($this->user->id);

            $codes = $user->two_factor_recovery_codes;

            if (! is_array($codes) || ! in_array($this->code, $codes, true)) {
                return false;
            }

            $user->two_factor_recovery_codes = array_values(array_diff($codes, [$this->code]));
            $user->save();

            return true;
        });
    }
}
