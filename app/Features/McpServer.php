<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Features;

use App\Models\Account;
use Laravel\Pennant\Attributes\Name;
use Laravel\Pennant\Feature;

#[Name('mcp-server')]
class McpServer
{
    /**
     * On for every account until the administrator switches it off. The null scope stands for
     * every account, and answering it here is what makes the flag ship switched on.
     */
    public function resolve(?Account $account): bool
    {
        if ($account === null) {
            return true;
        }

        return Feature::for(null)->active(self::class);
    }
}
