<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Models\Account;

/**
 * Share free plan totals while drawing one screen. A write must always check
 * the current totals, even when it creates several records in one request.
 */
class AccountUsage
{
    private ?int $contacts = null;

    private ?int $vaults = null;

    private function __construct(
        private readonly Account $account,
    ) {}

    public static function for(Account $account): self
    {
        $request = request();

        if (! $request->isMethod('GET') || $request->route() === null) {
            return new self($account);
        }

        $key = 'account_usage_'.$account->id;
        $usage = $request->attributes->get($key);

        if (! $usage instanceof self) {
            $usage = new self($account);
            $request->attributes->set($key, $usage);
        }

        return $usage;
    }

    public function contactCount(): int
    {
        return $this->contacts ??= $this->account->contactCount();
    }

    public function vaultCount(): int
    {
        return $this->vaults ??= $this->account->vaults()->count();
    }

    public function setVaultCount(int $count): void
    {
        $this->vaults = $count;
    }
}
