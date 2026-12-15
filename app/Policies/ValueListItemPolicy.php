<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Policies;

use App\Models\User;
use App\Models\ValueListItem;
use Illuminate\Auth\Access\Response;

class ValueListItemPolicy
{
    public function delete(User $user, ValueListItem $item): Response
    {
        if ($item->usage_count > 0) {
            return Response::deny(__('The value is in use and stays.'));
        }

        return Response::allow();
    }
}
