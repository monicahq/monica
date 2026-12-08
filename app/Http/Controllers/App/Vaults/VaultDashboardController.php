<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Http\Controllers\Controller;
use App\Jobs\RecordVaultVisit;
use App\Models\Vault;
use App\ViewModels\Vaults\VaultDashboardViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VaultDashboardController extends Controller
{
    public function attention(Request $request, Vault $vault): View
    {
        return $this->dashboard($request, $vault, 'attention');
    }

    public function keepInTouch(Request $request, Vault $vault): View|RedirectResponse
    {
        $viewModel = new VaultDashboardViewModel(
            user: $request->user(),
            vault: $vault,
            currentView: 'keep-in-touch',
        );

        if (! $viewModel->keepInTouch()->isOffered()) {
            return redirect()->route('vaults.show', $vault);
        }

        RecordVaultVisit::dispatch(vault: $vault)->onQueue('low');

        return view('app.vaults.show', ['viewModel' => $viewModel]);
    }

    public function favourites(Request $request, Vault $vault): View
    {
        return $this->dashboard($request, $vault, 'favourites');
    }

    public function recentlyViewed(Request $request, Vault $vault): View
    {
        return $this->dashboard($request, $vault, 'recent');
    }

    private function dashboard(Request $request, Vault $vault, string $currentView): View
    {
        RecordVaultVisit::dispatch(vault: $vault)->onQueue('low');

        return view('app.vaults.show', [
            'viewModel' => new VaultDashboardViewModel(
                user: $request->user(),
                vault: $vault,
                currentView: $currentView,
            ),
        ]);
    }
}
