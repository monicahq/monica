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
use Illuminate\View\View;

class SmartListPositionController extends Controller
{
    public function index(Request $request, Vault $vault): View
    {
        return view('app.vaults.smart-lists.order', [
            'user' => $request->user(),
            'vault' => $vault,
            'smartLists' => $vault->smartLists()->get(),
        ]);
    }

    public function update(Request $request, Vault $vault, SmartList $smartList): RedirectResponse
    {
        $validated = $request->validate([
            'position' => ['required', 'integer', 'min:1'],
        ]);

        $direction = (int) $validated['position'] < $smartList->position ? 'up' : 'down';

        new UpdateSmartListPosition(user: $request->user(), smartList: $smartList, position: (int) $validated['position'])->execute();

        return back()
            ->with('status', __('The smart list is moved.'))
            ->with('moved', $smartList->uuid)
            ->with('direction', $direction);
    }
}
