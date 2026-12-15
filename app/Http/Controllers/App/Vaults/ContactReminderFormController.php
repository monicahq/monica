<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Helpers\AlpineAjaxTargets;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Vault;
use App\ViewModels\Vaults\ContactViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactReminderFormController extends Controller
{
    public function new(Request $request, Vault $vault, Contact $contact): View
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);

        $viewModel = new ContactViewModel(
            user: $request->user(),
            vault: $vault,
            contact: $contact,
            opensReminderForm: true,
        );

        $targets = AlpineAjaxTargets::from($request);

        return view($viewModel->drawsTargetsAlone($targets) ? 'app.vaults.contacts.panels' : 'app.vaults.contacts.show', [
            'viewModel' => $viewModel,
            'targets' => $targets,
        ]);
    }
}
