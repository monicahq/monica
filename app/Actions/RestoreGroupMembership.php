<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Exceptions\CannotRestoreFromTheTrash;
use App\Jobs\LogUserAction;
use App\Models\GroupMember;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Bring a membership of a group back from the vault's trash.
 */
class RestoreGroupMembership
{
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly GroupMember $membership,
    ) {}

    public function execute(): void
    {
        $this->validate();

        $this->membership->restoreFromTheTrash();

        $this->membership->group->touch();

        $this->log();
    }

    private function validate(): void
    {
        if ($this->vault->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This vault is in another account.');
        }

        if ($this->membership->account_id !== $this->user->account_id || $this->membership->group->vault_id !== $this->vault->id) {
            throw new ModelNotFoundException('This record is in another vault.');
        }

        if (! $this->membership->trashed()) {
            throw new ModelNotFoundException('This record is not deleted.');
        }

        if ($this->membership->left_on !== null) {
            return;
        }

        $isAlreadyIn = GroupMember::query()
            ->where('group_id', $this->membership->group_id)
            ->where('contact_id', $this->membership->contact_id)
            ->whereNull('left_on')
            ->exists();

        if ($isAlreadyIn) {
            throw new CannotRestoreFromTheTrash(__(':name is already in this group.', ['name' => $this->membership->contact->name]));
        }
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::GroupMembershipRestoration,
            vault: $this->vault,
            parameters: ['name' => $this->membership->contact->name, 'group' => $this->membership->group->name],
            loggable: $this->membership->group,
        );
    }
}
