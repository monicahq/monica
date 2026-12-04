<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Auth;

use App\Helpers\PasskeyAvailability;
use App\Models\User;

class ConfirmPasswordViewModel
{
    public function __construct(
        private readonly User $user,
    ) {}

    public function offersPassword(): bool
    {
        return $this->user->password !== null;
    }

    public function offersPasskey(): bool
    {
        return $this->user->hasPasskeys() && PasskeyAvailability::onThisInstance();
    }

    public function passkeysUnavailableReason(): ?string
    {
        return PasskeyAvailability::reason();
    }
}
