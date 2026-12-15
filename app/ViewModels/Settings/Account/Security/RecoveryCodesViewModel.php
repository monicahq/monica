<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Settings\Account\Security;

use App\Models\User;

class RecoveryCodesViewModel
{
    /** @param  array<int, string>  $codes */
    public function __construct(
        private readonly User $user,
        private readonly array $codes,
    ) {}

    public function user(): User
    {
        return $this->user;
    }

    /** @return array<int, string> */
    public function codes(): array
    {
        return $this->codes;
    }

    public function hasCodes(): bool
    {
        return $this->codes !== [];
    }
}
