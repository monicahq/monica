<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\RelationshipStatusEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\CannotRestoreFromTheTrash;
use App\Exceptions\RelationshipIsAlreadyRecorded;
use App\Exceptions\RelationshipWouldLoopParentage;
use App\Jobs\LogUserAction;
use App\Models\Relationship;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Bring a relationship back from the vault's trash, unless the same two people have been linked the
 * same way again in the meantime, or the link would make somebody their own ancestor.
 */
class RestoreRelationship
{
    use RefusesADuplicateRelationship;
    use RefusesALoopInParentage;

    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly Relationship $relationship,
    ) {}

    public function execute(): void
    {
        $this->validate();

        $this->relationship->restoreFromTheTrash();

        $this->log();
    }

    private function validate(): void
    {
        if ($this->vault->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This vault is in another account.');
        }

        if ($this->relationship->account_id !== $this->user->account_id || $this->relationship->vault_id !== $this->vault->id) {
            throw new ModelNotFoundException('This record is in another vault.');
        }

        if (! $this->relationship->trashed()) {
            throw new ModelNotFoundException('This record is not deleted.');
        }

        $relationshipType = $this->relationship->relationshipType()->withTrashed()->firstOrFail();

        try {
            if ($this->relationship->status === RelationshipStatusEnum::Current) {
                $this->refuseADuplicateRelationship(
                    relationshipType: $relationshipType,
                    sideA: $this->relationship->contactA,
                    sideB: $this->relationship->contactB,
                    vaultId: $this->relationship->vault_id,
                    ignoring: $this->relationship->id,
                );
            }

            $this->refuseALoopInParentage(
                relationshipType: $relationshipType,
                sideA: $this->relationship->contactA,
                sideB: $this->relationship->contactB,
                accountId: $this->user->account_id,
                vaultId: $this->relationship->vault_id,
                ignoring: $this->relationship->id,
            );
        } catch (RelationshipIsAlreadyRecorded|RelationshipWouldLoopParentage $e) {
            throw new CannotRestoreFromTheTrash($e->getMessage());
        }
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::RelationshipRestoration,
            vault: $this->vault,
            parameters: ['name' => $this->relationship->contactA->name, 'other' => $this->relationship->contactB->name],
            loggable: $this->relationship,
        );
    }
}
