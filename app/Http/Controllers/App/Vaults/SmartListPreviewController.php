<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Http\Controllers\Controller;
use App\Models\Vault;
use App\ViewModels\Vaults\SmartListBuilderViewModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SmartListPreviewController extends Controller
{
    public function show(Request $request, Vault $vault): View
    {
        $validated = $request->validate([
            'definition' => ['required', 'string', 'json'],
            'template_scope' => ['required', Rule::in(['all', 'some'])],
            'template_ids' => ['nullable', 'array'],
            'template_ids.*' => ['string', 'uuid'],
        ]);

        $definition = json_decode($validated['definition'], true);

        return view('app.vaults.smart-lists._preview', [
            'viewModel' => new SmartListBuilderViewModel(
                user: $request->user(),
                vault: $vault,
                draft: is_array($definition) ? $definition : null,
                draftTemplateIds: $validated['template_scope'] === 'all'
                    ? null
                    : array_values(array_map(strval(...), $validated['template_ids'] ?? [])),
                usesDraft: true,
            ),
        ]);
    }
}
