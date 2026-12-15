<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Admin;

use App\Actions\ReloadStripeCatalogue;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StripeCatalogueReloadController extends Controller
{
    public function create(Request $request): RedirectResponse
    {
        $isAvailable = new ReloadStripeCatalogue(administrator: $request->user())->execute();

        if (! $isAvailable) {
            return redirect()->route('admin.billing.index')->with('error', __('The catalogue could not be read.'));
        }

        return redirect()->route('admin.billing.index')->with('status', __('The catalogue was read again.'));
    }
}
