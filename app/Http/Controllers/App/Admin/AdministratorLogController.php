<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Helpers\PageSize;
use App\Http\Controllers\Controller;
use App\ViewModels\Admin\AdministratorLogsViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdministratorLogController extends Controller
{
    public function index(Request $request): View
    {
        return view('app.admin.logs.index', [
            'viewModel' => new AdministratorLogsViewModel(
                viewer: $request->user(),
                administratorId: $request->integer('administrator') ?: null,
                accountId: $request->integer('account') ?: null,
                size: PageSize::from($request, AdministratorLogsViewModel::PER_PAGE),
            ),
        ]);
    }
}
