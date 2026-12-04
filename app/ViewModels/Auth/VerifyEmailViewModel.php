<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Auth;

class VerifyEmailViewModel extends GuestViewModel
{
    public function __construct(
        private readonly string $email,
    ) {}

    public function email(): string
    {
        return $this->email;
    }
}
