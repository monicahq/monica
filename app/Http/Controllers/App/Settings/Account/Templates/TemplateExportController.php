<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Templates;

use App\Actions\ExportTemplate;
use App\Helpers\StructureFile;
use App\Http\Controllers\Controller;
use App\Models\Template;
use App\ViewModels\Settings\Account\Templates\ShareTemplateViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TemplateExportController extends Controller
{
    public function index(Request $request, Template $template): View
    {
        abort_if($template->structure->published_version_id === null, 404);

        return view('app.settings.account.templates.export', [
            'viewModel' => new ShareTemplateViewModel(
                user: $request->user(),
                template: $template,
            ),
        ]);
    }

    public function show(Request $request, Template $template): StreamedResponse
    {
        abort_if($template->structure->published_version_id === null, 404);

        $file = new ExportTemplate(
            user: $request->user(),
            template: $template,
        )->execute();

        return response()->streamDownload(
            function () use ($file): void {
                echo StructureFile::encode($file);
            },
            StructureFile::nameOfTemplate($template),
            ['Content-Type' => 'application/json'],
        );
    }
}
