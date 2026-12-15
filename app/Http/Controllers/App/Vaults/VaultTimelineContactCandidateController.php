<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Http\Controllers\Controller;
use App\Models\Vault;
use App\ViewModels\Vaults\TimelineContactCandidatesViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VaultTimelineContactCandidateController extends Controller
{
    public function index(Request $request, Vault $vault): View
    {
        return view('app.vaults.timeline-contact-candidates', [
            'viewModel' => new TimelineContactCandidatesViewModel(
                user: $request->user(),
                vault: $vault,
                query: $request->string('query')->limit(255, '')->toString(),
            ),
        ]);
    }
}
