<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Settings\Account\Transfer;

use App\Actions\CreateAccountExport;
use App\Http\Controllers\Controller;
use App\ViewModels\Settings\Account\Transfer\AccountExportsViewModel;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountExportController extends Controller
{
    public function index(Request $request): View
    {
        return view('app.settings.account.transfer.export', [
            'viewModel' => new AccountExportsViewModel(
                user: $request->user(),
            ),
        ]);
    }

    public function create(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vault' => ['nullable', 'integer'],
        ]);

        try {
            new CreateAccountExport(
                user: $request->user(),
                vaultIds: ($validated['vault'] ?? null) === null ? null : [(int) $validated['vault']],
            )->execute();
        } catch (AuthorizationException $exception) {
            return redirect()->route('settings.accountExports.index')
                ->with('error', $exception->getMessage());
        }

        return redirect()->route('settings.accountExports.index')
            ->with('status', __('The export is being prepared. You will get an email when it is ready.'));
    }
}
