<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\CancelContactRhythmSnooze;
use App\Actions\SnoozeContactRhythm;
use App\Exceptions\RhythmIsNotValid;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Vault;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactRhythmSnoozeController extends Controller
{
    public function update(Request $request, Vault $vault, Contact $contact): RedirectResponse
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);

        $validated = $request->validate([
            'until' => ['required', 'date_format:Y-m-d'],
        ]);

        try {
            $rhythm = new SnoozeContactRhythm(user: $request->user(), contact: $contact, until: $validated['until'])->execute();
        } catch (RhythmIsNotValid $e) {
            return back()->withErrors([$e->field ?? 'until' => $e->getMessage()])->withInput();
        } catch (AuthorizationException $e) {
            return back()->withErrors(['until' => $e->getMessage()]);
        }

        return redirect()->route('contacts.show', ['vault' => $vault, 'contact' => $contact])
            ->with('rhythmSnoozed', $rhythm->snoozed_until !== null);
    }

    public function destroy(Request $request, Vault $vault, Contact $contact): RedirectResponse
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);

        try {
            new CancelContactRhythmSnooze(user: $request->user(), contact: $contact)->execute();
        } catch (AuthorizationException $e) {
            return back()->withErrors(['until' => $e->getMessage()]);
        }

        return redirect()->route('contacts.show', ['vault' => $vault, 'contact' => $contact])
            ->with('status', __('Snooze cancelled.'));
    }
}
