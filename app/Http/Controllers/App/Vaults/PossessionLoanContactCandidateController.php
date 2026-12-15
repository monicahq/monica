<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Http\Controllers\Controller;
use App\Models\Possession;
use App\Models\Vault;
use App\ViewModels\Vaults\PossessionLoanContactCandidatesViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PossessionLoanContactCandidateController extends Controller
{
    public function index(Request $request, Vault $vault, Possession $possession): View
    {
        return view('app.vaults.possessions.loan-contact-candidates', [
            'viewModel' => new PossessionLoanContactCandidatesViewModel(
                user: $request->user(),
                vault: $vault,
                query: $request->string('query')->limit(255, '')->toString(),
            ),
        ]);
    }
}
