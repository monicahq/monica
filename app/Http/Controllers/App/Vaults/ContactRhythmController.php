<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\CreateContactRhythm;
use App\Actions\DestroyContactRhythm;
use App\Actions\UpdateContactRhythm;
use App\Enums\KeepInTouchViewEnum;
use App\Enums\RhythmFrequencyEnum;
use App\Exceptions\RhythmIsNotValid;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Vault;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactRhythmController extends Controller
{
    public function create(Request $request, Vault $vault, Contact $contact): RedirectResponse
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);

        $validated = $this->validated($request);

        try {
            new CreateContactRhythm(
                user: $request->user(),
                contact: $contact,
                frequency: RhythmFrequencyEnum::from($validated['frequency']),
                days: isset($validated['days']) ? (int) $validated['days'] : null,
            )->execute();
        } catch (RhythmIsNotValid $e) {
            return back()->withErrors([$e->field ?? 'frequency' => $e->getMessage()])->withInput();
        } catch (AuthorizationException $e) {
            return back()->withErrors(['frequency' => $e->getMessage()]);
        }

        return $this->back($request, $vault, $contact)
            ->with('status', __('Keep in touch is on.'))
            ->with('status_description', __('Monica will suggest a moment to reconnect with :name.', ['name' => $contact->name]));
    }

    public function update(Request $request, Vault $vault, Contact $contact): RedirectResponse
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);

        $validated = $this->validated($request);

        try {
            new UpdateContactRhythm(
                user: $request->user(),
                contact: $contact,
                frequency: RhythmFrequencyEnum::from($validated['frequency']),
                days: isset($validated['days']) ? (int) $validated['days'] : null,
            )->execute();
        } catch (RhythmIsNotValid $e) {
            return back()->withErrors([$e->field ?? 'frequency' => $e->getMessage()])->withInput();
        } catch (AuthorizationException $e) {
            return back()->withErrors(['frequency' => $e->getMessage()]);
        }

        return $this->back($request, $vault, $contact)
            ->with('status', __('Rhythm changed.'));
    }

    public function destroy(Request $request, Vault $vault, Contact $contact): RedirectResponse
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);

        new DestroyContactRhythm(user: $request->user(), contact: $contact)->execute();

        return $this->back($request, $vault, $contact)
            ->with('status', __('Keep in touch is off.'))
            ->with('status_description', __('Last in touch stays as it was.'));
    }

    /** @return array{frequency: string, days?: int|string|null} */
    private function validated(Request $request): array
    {
        return $request->validate([
            'frequency' => ['required', Rule::enum(RhythmFrequencyEnum::class)],
            'days' => ['nullable', 'required_if:frequency,days', 'integer', 'min:1', 'max:'.RhythmFrequencyEnum::MAXIMUM_DAYS],
            'return' => ['nullable', Rule::enum(KeepInTouchViewEnum::class)],
        ]);
    }

    private function back(Request $request, Vault $vault, Contact $contact): RedirectResponse
    {
        $view = KeepInTouchViewEnum::tryFrom($request->string('return')->toString());

        if ($view !== null) {
            return redirect()->route($view->routeName(), ['vault' => $vault]);
        }

        return redirect()->route('contacts.show', ['vault' => $vault, 'contact' => $contact]);
    }
}
