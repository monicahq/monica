<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\UpdateDashboardSection;
use App\Enums\DashboardSectionEnum;
use App\Helpers\AlpineAjaxTargets;
use App\Http\Controllers\Controller;
use App\Models\Vault;
use App\ViewModels\Vaults\VaultDashboardViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardSectionController extends Controller
{
    public function update(Request $request, Vault $vault, DashboardSectionEnum $section): View|RedirectResponse
    {
        $request->validate([
            'expanded' => ['required', 'boolean'],
        ]);

        $user = new UpdateDashboardSection(
            user: $request->user(),
            section: $section,
            isExpanded: $request->boolean('expanded'),
        )->execute();

        if (in_array("dashboard-section-{$section->value}", AlpineAjaxTargets::from($request), true)) {
            $data = new VaultDashboardViewModel(user: $user, vault: $vault)->section($section);

            return view('app.vaults._dashboard-section', [
                'section' => $data,
                'sectionKey' => $section->value,
                'wasToggled' => true,
            ]);
        }

        return redirect()->route('vaults.show', $vault)
            ->with('dashboardSectionToggled', $section->value);
    }
}
