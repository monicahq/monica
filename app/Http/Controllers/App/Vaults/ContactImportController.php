<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\CreateAccountImport;
use App\Http\Controllers\Controller;
use App\Models\Vault;
use App\ViewModels\Settings\Account\Transfer\AccountImportsViewModel;
use App\ViewModels\Vaults\ContactImportViewModel;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactImportController extends Controller
{
    public function new(Request $request, Vault $vault): View
    {
        return view('app.vaults.contacts.import', [
            'viewModel' => new ContactImportViewModel(
                user: $request->user(),
                vault: $vault,
            ),
        ]);
    }

    public function create(Request $request, Vault $vault): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:'.AccountImportsViewModel::MAXIMUM_UPLOAD_IN_KILOBYTES],
        ]);

        try {
            $import = new CreateAccountImport(
                user: $request->user(),
                file: $validated['file'],
                vault: $vault,
            )->execute();
        } catch (AuthorizationException $exception) {
            return redirect()->route('contacts.imports.new', $vault)
                ->withErrors(['file' => $exception->getMessage()]);
        }

        return redirect()->route('settings.accountImports.show', $import)
            ->with('status', __('The file is being read.'));
    }
}
