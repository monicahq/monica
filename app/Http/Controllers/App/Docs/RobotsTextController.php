<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Docs;

use App\Http\Controllers\Controller;
use App\ViewModels\Docs\DocsViewModel;
use Illuminate\Http\Response;

class RobotsTextController extends Controller
{
    public function index(): Response
    {
        return response(new DocsViewModel()->robotsText(), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
