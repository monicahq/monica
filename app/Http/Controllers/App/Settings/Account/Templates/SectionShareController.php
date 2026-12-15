<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Templates;

use App\Http\Controllers\Controller;
use App\Models\StructureVersionSection;
use App\Models\Template;
use App\ViewModels\Settings\Account\Templates\ShareSectionViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SectionShareController extends Controller
{
    public function index(Request $request, Template $template, StructureVersionSection $structureVersionSection): View
    {
        abort_unless($structureVersionSection->isReachableThrough($request->user(), $template), 404);
        abort_if($structureVersionSection->sectionVersion->status->isEditable(), 404);

        return view('app.settings.account.templates.section-share', [
            'viewModel' => new ShareSectionViewModel(
                user: $request->user(),
                template: $template,
                row: $structureVersionSection,
            ),
        ]);
    }
}
