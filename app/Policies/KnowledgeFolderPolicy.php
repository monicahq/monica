<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Policies;

use App\Models\KnowledgeFolder;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class KnowledgeFolderPolicy
{
    public function delete(User $user, KnowledgeFolder $folder, ?bool $hasOtherFolders = null): Response
    {
        $hasOtherFolders ??= KnowledgeFolder::query()
            ->where('vault_id', $folder->vault_id)
            ->whereKeyNot($folder->id)
            ->exists();

        if (! $hasOtherFolders) {
            return Response::deny(__('The last folder cannot be deleted. Knowledge needs at least one.'));
        }

        return Response::allow();
    }
}
