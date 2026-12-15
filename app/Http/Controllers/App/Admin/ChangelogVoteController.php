<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Http\Controllers\Controller;
use App\ViewModels\Admin\ChangelogVotesViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChangelogVoteController extends Controller
{
    public function index(Request $request): View
    {
        return view('app.admin.changelog.votes', [
            'viewModel' => new ChangelogVotesViewModel(
                sort: ChangelogVotesViewModel::sortFrom($request->string('sort')->toString()),
            ),
        ]);
    }
}
