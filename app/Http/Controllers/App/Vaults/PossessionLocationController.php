<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Vault;
use App\ViewModels\Vaults\PossessionsViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PossessionLocationController extends Controller
{
    public function show(Request $request, Vault $vault, Location $location): View
    {
        return view('app.vaults.possessions.index', [
            'viewModel' => new PossessionsViewModel(
                user: $request->user(),
                vault: $vault,
                location: $location,
            ),
        ]);
    }
}
