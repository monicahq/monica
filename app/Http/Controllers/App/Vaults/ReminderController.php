<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\DestroyReminder;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\Group;
use App\Models\Reminder;
use App\Models\Vault;
use App\ViewModels\Vaults\ReminderViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReminderController extends Controller
{
    public function show(Request $request, Vault $vault, Reminder $reminder): View
    {
        abort_unless($reminder->vault_id === $vault->id, 404);

        return view('app.vaults.reminders.show', [
            'viewModel' => new ReminderViewModel(
                user: $request->user(),
                vault: $vault,
                reminder: $reminder,
                deliveryPage: max(1, $request->integer('deliveryPage', 1)),
            ),
        ]);
    }

    public function destroy(Request $request, Vault $vault, Reminder $reminder): RedirectResponse
    {
        abort_unless($reminder->vault_id === $vault->id, 404);

        $record = $reminder->remindable;

        new DestroyReminder(user: $request->user(), reminder: $reminder)->execute();

        $destination = match (true) {
            $record instanceof Contact => route('contacts.reminders.index', ['vault' => $vault, 'contact' => $record]),
            $record instanceof Group => route('groups.show', ['vault' => $vault, 'group' => $record]),
            $record instanceof Entity => route('entities.show', ['vault' => $vault, 'entityType' => $record->entityType, 'entity' => $record]),
            default => route('reminders.index', $vault),
        };

        return redirect($destination)
            ->with('status', __('The reminder is deleted.'))
            ->with('status_description', __('The answers you gave are kept.'));
    }
}
