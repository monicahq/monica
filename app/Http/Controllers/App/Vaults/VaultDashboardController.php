<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Enums\KeepInTouchViewEnum;
use App\Helpers\PageSize;
use App\Http\Controllers\Controller;
use App\Jobs\RecordVaultVisit;
use App\Models\Vault;
use App\ViewModels\Vaults\VaultDashboardViewModel;
use App\ViewModels\Vaults\VaultKeepInTouchViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VaultDashboardController extends Controller
{
    public function attention(Request $request, Vault $vault): View
    {
        return $this->dashboard($request, $vault, 'attention');
    }

    public function keepInTouch(Request $request, Vault $vault): View
    {
        return $this->dashboard($request, $vault, 'keep-in-touch', KeepInTouchViewEnum::NeedsAttention);
    }

    public function keepInTouchUpcoming(Request $request, Vault $vault): View
    {
        return $this->dashboard($request, $vault, 'keep-in-touch', KeepInTouchViewEnum::Upcoming);
    }

    public function keepInTouchAll(Request $request, Vault $vault): View
    {
        return $this->dashboard($request, $vault, 'keep-in-touch', KeepInTouchViewEnum::All);
    }

    public function favourites(Request $request, Vault $vault): View
    {
        return $this->dashboard($request, $vault, 'favourites');
    }

    public function recentlyViewed(Request $request, Vault $vault): View
    {
        return $this->dashboard($request, $vault, 'recent');
    }

    private function dashboard(Request $request, Vault $vault, string $currentView, KeepInTouchViewEnum $keepInTouchView = KeepInTouchViewEnum::NeedsAttention): View
    {
        RecordVaultVisit::dispatch(vault: $vault)->onQueue('low');

        return view('app.vaults.show', [
            'viewModel' => new VaultDashboardViewModel(
                user: $request->user(),
                vault: $vault,
                currentView: $currentView,
                keepInTouchView: $keepInTouchView,
                keepInTouchSize: PageSize::from($request, VaultKeepInTouchViewModel::PER_PAGE),
            ),
        ]);
    }
}
