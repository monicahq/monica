<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Logs;

use App\Http\Controllers\Controller;
use App\ViewModels\Settings\Account\Logs\LogsViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogController extends Controller
{
    public function index(Request $request): View
    {
        return view('app.settings.account.logs.index', [
            'viewModel' => new LogsViewModel(
                user: $request->user(),
            ),
        ]);
    }
}
