<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\UpdateSmartListPosition;
use App\Http\Controllers\Controller;
use App\Models\SmartList;
use App\Models\Vault;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SmartListPositionController extends Controller
{
    public function update(Request $request, Vault $vault, SmartList $smartList): RedirectResponse
    {
        $validated = $request->validate([
            'position' => ['required', 'integer', 'min:1'],
        ]);

        new UpdateSmartListPosition(user: $request->user(), smartList: $smartList, position: (int) $validated['position'])->execute();

        return back()->with('status', __('The smart list is moved.'));
    }
}
