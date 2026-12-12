<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Models\User;
use App\Models\Vault;

/**
 * Where somebody lands on the smart lists of a vault that holds none yet: what a smart list is,
 * and the way to write one.
 */
class SmartListsViewModel
{
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
    ) {}

    public function vault(): Vault
    {
        return $this->vault;
    }

    public function user(): User
    {
        return $this->user;
    }

    /** @return list<array{id: string, name: string, description: string, url: string}> */
    public function suggestions(): array
    {
        return new SmartListSuggestions(vault: $this->vault)->all();
    }

    public function newUrl(): string
    {
        return route('smartLists.new', $this->vault);
    }
}
