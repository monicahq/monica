<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Http\Controllers\Controller;
use App\Models\Vault;
use App\ViewModels\Vaults\VaultSettingsViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VaultSettingsController extends Controller
{
    public function index(Request $request, Vault $vault): View
    {
        return view('app.vaults.settings', [
            'viewModel' => new VaultSettingsViewModel(
                user: $request->user(),
                vault: $vault,
            ),
        ]);
    }
}
