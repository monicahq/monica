<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Support;

use App\Enums\SupportRequestStatusEnum;
use App\Models\SupportRequest;
use App\Models\User;

class SupportNavigation
{
    public function __construct(
        private readonly User $user,
    ) {}

    public function openRequestCount(): int
    {
        return once(fn (): int => SupportRequest::query()
            ->where('account_id', $this->user->account_id)
            ->where('status', '!=', SupportRequestStatusEnum::Solved->value)
            ->count());
    }
}
