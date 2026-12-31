<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Policies;

use App\Models\KnowledgeListColumn;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class KnowledgeListColumnPolicy
{
    public function delete(User $user, KnowledgeListColumn $column, ?bool $hasOtherColumns = null): Response
    {
        $hasOtherColumns ??= KnowledgeListColumn::query()
            ->where('knowledge_list_id', $column->knowledge_list_id)
            ->whereKeyNot($column->id)
            ->exists();

        if (! $hasOtherColumns) {
            return Response::deny(__('The last column cannot be removed. A list needs at least one.'));
        }

        return Response::allow();
    }
}
