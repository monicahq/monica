<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Actions\StartSearchIndexRebuild;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SearchIndexRebuildController extends Controller
{
    public function create(Request $request, string $kind): RedirectResponse
    {
        new StartSearchIndexRebuild(
            kind: $kind,
            administrator: $request->user(),
        )->execute();

        return redirect()->route('admin.search.index')
            ->with('status', __('The rebuild has started.'))
            ->with('status_description', __('Search misses records of this kind until it has finished.'));
    }
}
