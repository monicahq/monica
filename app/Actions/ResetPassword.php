<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

/**
 * Set a new password for somebody who followed a reset link. While the address was never confirmed,
 * everything else that reaches the account is revoked, since somebody else may have created it.
 */
class ResetPassword
{
    private User $user;

    public function __construct(
        private string $email,
        private readonly string $token,
        private readonly string $password,
    ) {}

    public function execute(): User
    {
        $this->sanitize();
        $this->reset();

        return $this->user;
    }

    private function sanitize(): void
    {
        $this->email = mb_strtolower($this->email);
    }

    private function reset(): void
    {
        $status = Password::reset([
            'email' => $this->email,
            'token' => $this->token,
            'password' => $this->password,
        ], function (User $user): void {
            $this->user = $user;

            $this->update();
        });

        if ($status !== Password::PasswordReset) {
            throw ValidationException::withMessages([
                'email' => __(Password::InvalidToken),
            ]);
        }
    }

    private function update(): void
    {
        if (! $this->user->hasVerifiedEmail()) {
            new RevokeUserCredentials(user: $this->user)->execute();
        }

        new UpdateUserPassword(
            user: $this->user,
            password: $this->password,
        )->execute();
    }
}
