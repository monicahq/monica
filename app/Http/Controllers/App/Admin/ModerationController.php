<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Helpers\PageSize;
use App\Http\Controllers\Controller;
use App\Models\MarketplaceListingVersion;
use App\ViewModels\Admin\ModerationQueueViewModel;
use App\ViewModels\Admin\ModerationSubmissionViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModerationController extends Controller
{
    public function index(Request $request): View
    {
        return view('app.admin.moderation.index', [
            'viewModel' => new ModerationQueueViewModel(
                size: PageSize::from($request, ModerationQueueViewModel::PER_PAGE),
            ),
        ]);
    }

    public function show(MarketplaceListingVersion $version): View
    {
        return view('app.admin.moderation.show', [
            'viewModel' => new ModerationSubmissionViewModel(
                version: $version,
            ),
        ]);
    }
}
