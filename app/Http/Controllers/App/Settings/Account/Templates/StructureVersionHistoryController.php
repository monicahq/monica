<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Templates;

use App\Http\Controllers\Controller;
use App\Models\Template;
use App\ViewModels\Settings\Account\Templates\StructureVersionHistoryViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StructureVersionHistoryController extends Controller
{
    public function index(Request $request, Template $template): View
    {
        return view('app.settings.account.templates.versions', [
            'viewModel' => new StructureVersionHistoryViewModel(
                user: $request->user(),
                template: $template,
            ),
        ]);
    }
}
