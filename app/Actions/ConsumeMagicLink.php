<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\MeasurementEnum;
use App\Enums\SignInMethodEnum;
use App\Enums\UserActionEnum;
use App\Helpers\Measurement;
use App\Jobs\CheckLastLogin;
use App\Jobs\LogUserAction;
use App\Models\MagicLink;
use App\Models\User;
use App\Notifications\NewLoginDetected;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

/**
 * Spend a magic link and sign its owner in. The email announcing the sign in waits for the two
 * factor challenge when the owner has one.
 */
class ConsumeMagicLink
{
    private MagicLink $magicLink;

    private User $user;

    public function __construct(
        private readonly string $token,
        private readonly ?string $ip = null,
    ) {}

    public function execute(): User
    {
        $this->validate();
        $this->burn();
        $this->revokeUnverifiedCredentials();
        $this->stamp();
        $this->notify();
        $this->log();

        return $this->user;
    }

    private function validate(): void
    {
        $magicLink = MagicLink::query()
            ->with('user')
            ->where('token', hash('sha256', $this->token))
            ->first();

        if ($magicLink === null
            || ! $magicLink->isUsable()
            || ! $magicLink->user->is_active
            || ! hash_equals($magicLink->token, hash('sha256', $this->token))) {
            Measurement::count(MeasurementEnum::SignIn, ['method' => 'email_link', 'outcome' => 'refused']);

            throw new ModelNotFoundException('Magic link not found');
        }

        $this->magicLink = $magicLink;
        $this->user = $magicLink->user;
    }

    private function burn(): void
    {
        $burned = MagicLink::query()
            ->whereKey($this->magicLink->id)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        if ($burned !== 1) {
            Measurement::count(MeasurementEnum::SignIn, ['method' => 'email_link', 'outcome' => 'refused']);

            throw new ModelNotFoundException('Magic link not found');
        }
    }

    private function revokeUnverifiedCredentials(): void
    {
        if ($this->user->hasVerifiedEmail()) {
            return;
        }

        // The link alone does not sign them in, so it does not revoke anything either.
        if ($this->user->usesTwoFactorAuthentication()) {
            return;
        }

        new RevokeUserCredentials(user: $this->user)->execute();

        if ($this->user->password === null) {
            return;
        }

        // A random password rather than none: the framework only signs out open sessions when a password replaces another.
        new UpdateUserPassword(user: $this->user, password: Str::random(60))->execute();
    }

    private function stamp(): void
    {
        $this->user->last_login_at = now();
        $this->user->save();

        CheckLastLogin::dispatch(
            user: $this->user,
            ip: $this->ip ?? '',
        )->onQueue('low');
    }

    private function notify(): void
    {
        if ($this->user->usesTwoFactorAuthentication()) {
            return;
        }

        Measurement::count(MeasurementEnum::SignIn, ['method' => 'email_link', 'outcome' => 'accepted']);

        $this->user->notify(new NewLoginDetected(
            ip: $this->ip ?? '',
            method: SignInMethodEnum::EmailLink,
        ));
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::UserLogin,
        );
    }
}
