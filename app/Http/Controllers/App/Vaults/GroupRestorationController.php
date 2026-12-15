<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\RestoreGroup;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Vault;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GroupRestorationController extends Controller
{
    public function update(Request $request, Vault $vault, string $groupUuid): RedirectResponse
    {
        $group = Group::onlyTrashed()
            ->where('account_id', $request->user()->account_id)
            ->where('vault_id', $vault->id)
            ->where('uuid', $groupUuid)
            ->firstOrFail();

        new RestoreGroup(
            user: $request->user(),
            vault: $vault,
            group: $group,
        )->execute();

        return redirect()->route('groups.show', ['vault' => $vault, 'group' => $group])
            ->with('status', __('The group :name is back.', ['name' => $group->name]));
    }
}
