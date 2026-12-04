<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Docs;

use App\Http\Controllers\Controller;
use App\ViewModels\Docs\McpDocsViewModel;
use Illuminate\View\View;

class McpDocsController extends Controller
{
    public function index(): View
    {
        return view('app.docs.mcp', [
            'viewModel' => new McpDocsViewModel,
        ]);
    }

    public function show(string $family): View
    {
        $viewModel = new McpDocsViewModel;

        abort_if($viewModel->family($family) === null, 404);

        return view('app.docs.mcp-tools', [
            'viewModel' => $viewModel,
            'family' => $viewModel->family($family),
        ]);
    }
}
