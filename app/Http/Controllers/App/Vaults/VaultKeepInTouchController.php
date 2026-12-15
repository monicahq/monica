<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Http\Controllers\Controller;
use App\Models\Vault;
use App\ViewModels\Vaults\KeepInTouchBoardViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VaultKeepInTouchController extends Controller
{
    public function index(Request $request, Vault $vault): View
    {
        $moved = $request->session()->get('keep_in_touch_moved');

        return view('app.vaults.keep-in-touch.board', [
            'viewModel' => new KeepInTouchBoardViewModel(
                user: $request->user(),
                vault: $vault,
                query: $request->string('query')->trim()->toString(),
                movedContactId: is_int($moved) ? $moved : null,
                undone: $request->session()->get('keep_in_touch_undone') === true,
            ),
        ]);
    }
}
