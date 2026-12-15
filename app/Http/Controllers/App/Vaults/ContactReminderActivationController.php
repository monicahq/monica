<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\ReactivateReminders;
use App\Enums\ReminderInactiveReasonEnum;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Reminder;
use App\Models\Vault;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactReminderActivationController extends Controller
{
    public function update(Request $request, Vault $vault, Contact $contact, Reminder $reminder): RedirectResponse
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);
        abort_unless($reminder->vault_id === $vault->id && $reminder->remindable_type === $contact->getMorphClass() && $reminder->remindable_id === $contact->id, 404);

        if ($reminder->inactive_reason !== ReminderInactiveReasonEnum::ContactDeceased) {
            return back()->withErrors(['reminder' => __('Only a reminder suspended when the person was marked as deceased can be reactivated here.')]);
        }

        $restored = new ReactivateReminders(
            user: $request->user(),
            subject: $reminder,
            reason: ReminderInactiveReasonEnum::ContactDeceased,
        )->execute();

        if ($restored === 0 && ! $reminder->refresh()->is_active) {
            return back()->withErrors(['reminder' => __('This reminder is stopped.')]);
        }

        return back()->with('status', __('“:name” is active again.', ['name' => $reminder->name]));
    }
}
