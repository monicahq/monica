<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Enums\KeepInTouchLaneEnum;
use App\Http\Controllers\Controller;
use App\Models\Vault;
use App\ViewModels\Vaults\KeepInTouchBoardViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KeepInTouchLaneController extends Controller
{
    public function show(Request $request, Vault $vault, string $lane): View
    {
        $keepInTouchLane = KeepInTouchLaneEnum::tryFrom($lane);

        abort_if($keepInTouchLane === null, 404);

        $viewModel = new KeepInTouchBoardViewModel(
            user: $request->user(),
            vault: $vault,
            query: $request->string('query')->trim()->toString(),
        );

        return view('app.vaults.keep-in-touch.lane', [
            'viewModel' => $viewModel,
            'lane' => $viewModel->lane($keepInTouchLane, max(1, $request->integer('page', 1))),
        ]);
    }
}
