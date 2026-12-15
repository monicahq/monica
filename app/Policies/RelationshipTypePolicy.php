<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Policies;

use App\Models\RelationshipType;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RelationshipTypePolicy
{
    public function delete(User $user, RelationshipType $relationshipType): Response
    {
        if ($relationshipType->is_system) {
            return Response::deny(__('The type came with your account and stays.'));
        }

        if ($relationshipType->isInUse()) {
            return Response::deny(__('Relationships are written with this type, so it stays.'));
        }

        return Response::allow();
    }
}
