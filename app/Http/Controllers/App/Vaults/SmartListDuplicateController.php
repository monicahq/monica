<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\DuplicateSmartList;
use App\Http\Controllers\Controller;
use App\Models\SmartList;
use App\Models\Vault;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SmartListDuplicateController extends Controller
{
    public function create(Request $request, Vault $vault, SmartList $smartList): RedirectResponse
    {
        $copy = new DuplicateSmartList(user: $request->user(), smartList: $smartList)->execute();

        return redirect()->route('smartLists.edit', ['vault' => $vault, 'smartList' => $copy])
            ->with('status', __('The smart list is copied. Rename the copy and change what you need.'));
    }
}
