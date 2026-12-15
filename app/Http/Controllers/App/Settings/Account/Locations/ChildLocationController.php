<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Locations;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\ViewModels\Settings\Account\Locations\LocationsViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChildLocationController extends Controller
{
    public function new(Request $request, Location $location): View
    {
        return view('app.settings.account.locations.index', [
            'viewModel' => new LocationsViewModel(
                user: $request->user(),
                creating: true,
                parent: $location,
            ),
        ]);
    }
}
