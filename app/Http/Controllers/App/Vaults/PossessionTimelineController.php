<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Enums\PossessionTimelineSectionEnum;
use App\Http\Controllers\Controller;
use App\Models\Possession;
use App\Models\Vault;
use App\ViewModels\Vaults\PossessionTimelineViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PossessionTimelineController extends Controller
{
    public function index(Request $request, Vault $vault, Possession $possession, ?string $section = null): View
    {
        return view('app.vaults.possessions.timeline', [
            'viewModel' => new PossessionTimelineViewModel(
                user: $request->user(),
                possession: $possession,
                section: $section === null ? null : PossessionTimelineSectionEnum::from($section),
            ),
        ]);
    }
}
