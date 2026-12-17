<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Http\Controllers\Controller;
use App\ViewModels\Admin\OverviewAcquisition;
use App\ViewModels\Admin\OverviewViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OverviewController extends Controller
{
    public function index(Request $request): View
    {
        return view('app.admin.overview.index', [
            'viewModel' => new OverviewViewModel(
                user: $request->user(),
                period: OverviewAcquisition::periodFrom($request->string('period')->toString()),
            ),
        ]);
    }
}
