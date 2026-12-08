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
use App\Models\Vault;
use App\ViewModels\Vaults\VaultKeepInTouchViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VaultKeepInTouchController extends Controller
{
    public function index(Request $request, Vault $vault): View
    {
        return $this->show($request, $vault, KeepInTouchViewEnum::NeedsAttention);
    }

    public function upcoming(Request $request, Vault $vault): View
    {
        return $this->show($request, $vault, KeepInTouchViewEnum::Upcoming);
    }

    public function all(Request $request, Vault $vault): View
    {
        return $this->show($request, $vault, KeepInTouchViewEnum::All);
    }

    private function show(Request $request, Vault $vault, KeepInTouchViewEnum $view): View
    {
        return view('app.vaults.keep-in-touch.index', [
            'viewModel' => new VaultKeepInTouchViewModel(
                user: $request->user(),
                vault: $vault,
                view: $view,
                size: PageSize::from($request, VaultKeepInTouchViewModel::PER_PAGE),
            ),
        ]);
    }
}
