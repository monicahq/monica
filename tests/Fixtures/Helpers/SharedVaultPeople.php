<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Fixtures\Helpers;

use App\Helpers\VaultPeople;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Support\Collection;
use Override;

class SharedVaultPeople extends VaultPeople
{
    /** @var list<User> */
    public array $people;

    public function __construct(User ...$people)
    {
        $this->people = array_values($people);
    }

    /** @return Collection<int, User> */
    #[Override]
    public function in(Vault $vault): Collection
    {
        return new Collection($this->people);
    }

    #[Override]
    public function includes(Vault $vault, User $user): bool
    {
        return $this->in($vault)->contains('id', $user->id);
    }
}
