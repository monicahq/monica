<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\ViewModels\NotificationBarViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        return view('app.notifications._list', [
            'viewModel' => new NotificationBarViewModel(
                user: $request->user(),
                page: max(1, $request->integer('page', 1)),
            ),
        ]);
    }
}
