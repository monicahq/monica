<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Support;

use App\Http\Controllers\Controller;
use App\Models\SupportRequest;
use App\ViewModels\Support\SupportConfirmationViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportRequestConfirmationController extends Controller
{
    public function show(Request $request, SupportRequest $supportRequest): View
    {
        return view('app.support.confirmation', [
            'viewModel' => new SupportConfirmationViewModel(
                user: $request->user(),
                supportRequest: $supportRequest,
            ),
        ]);
    }
}
