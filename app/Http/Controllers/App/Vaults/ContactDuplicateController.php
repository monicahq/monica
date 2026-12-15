<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Helpers\PageSize;
use App\Http\Controllers\Controller;
use App\Models\Vault;
use App\ViewModels\Vaults\ContactDuplicatesViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactDuplicateController extends Controller
{
    public function index(Request $request, Vault $vault): View
    {
        return view('app.vaults.duplicates.index', [
            'viewModel' => new ContactDuplicatesViewModel(
                user: $request->user(),
                vault: $vault,
                size: PageSize::from($request, ContactDuplicatesViewModel::PER_PAGE),
            ),
        ]);
    }
}
