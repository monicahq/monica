<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Models\User;

/**
 * Whether an active administrator runs this instance, which decides whether support and testimonials
 * are offered. Registered as a scoped instance, so the answer is read once per request or job.
 */
class InstanceAdministrators
{
    private ?bool $exist = null;

    public function exist(): bool
    {
        return $this->exist ??= User::query()
            ->where('is_active', true)
            ->whereHas('administrator')
            ->exists();
    }
}
