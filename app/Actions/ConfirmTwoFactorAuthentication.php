<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Helpers\RecoveryCodes;
use App\Helpers\TextSanitizer;
use App\Jobs\LogUserAction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use PragmaRX\Google2FA\Google2FA;

/**
 * Finish enrolling somebody in two factor authentication.
 */
class ConfirmTwoFactorAuthentication
{
    private readonly string $code;

    private bool $turnsTwoFactorOn = false;

    public function __construct(
        private readonly User $user,
        string $code,
    ) {
        $this->code = TextSanitizer::plainText($code);
    }

    public function execute(): bool
    {
        if (! $this->verify()) {
            return false;
        }

        DB::transaction(function (): void {
            $this->confirm();
        });

        $this->log();

        return true;
    }

    private function verify(): bool
    {
        if ($this->user->two_factor_secret === null) {
            return false;
        }

        return (bool) new Google2FA()->verifyKey($this->user->two_factor_secret, $this->code);
    }

    private function confirm(): void
    {
        User::query()->whereKey($this->user->id)->lockForUpdate()->first();
        $this->user->refresh();

        $this->turnsTwoFactorOn = ! $this->user->usesTwoFactorAuthentication();

        if ($this->turnsTwoFactorOn) {
            $this->user->two_factor_recovery_codes = RecoveryCodes::generate();
        }

        $this->user->two_factor_confirmed_at = now();
        $this->user->save();
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: $this->turnsTwoFactorOn ? UserActionEnum::TwoFactorEnabled : UserActionEnum::AuthenticatorAppAdded,
        );
    }
}
