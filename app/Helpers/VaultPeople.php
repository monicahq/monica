<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Models\User;
use App\Models\Vault;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * Who has access to a vault, which today is the one person of its account. Everything that names a
 * person in a vault asks here, through the container, so sharing a vault changes this class alone.
 */
class VaultPeople
{
    /** @return Collection<int, User> */
    public function in(Vault $vault): Collection
    {
        return User::query()->where('account_id', $vault->account_id)->orderBy('id')->get()->toBase();
    }

    public function includes(Vault $vault, User $user): bool
    {
        return $user->account_id === $vault->account_id;
    }

    /**
     * The people these ids name, each once. One of them without access refuses the whole list, in the
     * words used for somebody who does not exist.
     *
     * @param  list<int|string>  $ids
     * @return Collection<int, User>
     *
     * @throws ValidationException
     */
    public function named(Vault $vault, array $ids, string $field = 'assignees'): Collection
    {
        $ids = array_values(array_unique(array_map(intval(...), $ids)));

        if ($ids === []) {
            return new Collection;
        }

        $people = $this->in($vault)->whereIn('id', $ids)->values();

        if ($people->count() !== count($ids)) {
            throw ValidationException::withMessages([$field => __('That person does not exist.')]);
        }

        return $people;
    }
}
