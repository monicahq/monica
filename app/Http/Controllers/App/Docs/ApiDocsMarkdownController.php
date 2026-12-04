<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Docs;

use App\Http\Controllers\Controller;
use App\ViewModels\Docs\ApiDocsViewModel;
use Illuminate\Http\Response;

class ApiDocsMarkdownController extends Controller
{
    public function index(): Response
    {
        return $this->markdown(new ApiDocsViewModel()->markdown());
    }

    public function show(string $section): Response
    {
        $viewModel = new ApiDocsViewModel;
        $found = $viewModel->section($section);

        abort_if($found === null, 404);

        return $this->markdown($viewModel->markdown($found));
    }

    private function markdown(string $body): Response
    {
        return response($body, 200, ['Content-Type' => 'text/markdown; charset=UTF-8']);
    }
}
