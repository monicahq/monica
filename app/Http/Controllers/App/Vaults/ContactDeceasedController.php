<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\MarkContactAsDeceased;
use App\Actions\RemoveContactDeceasedStatus;
use App\Actions\UpdateContactDeath;
use App\Exceptions\ContactDeathIsNotValid;
use App\Exceptions\LifeEventTypeIsNotAvailable;
use App\Exceptions\ReminderIsNotValid;
use App\Helpers\DeathDate;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Vault;
use App\ViewModels\Vaults\ContactDeceasedBlock;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactDeceasedController extends Controller
{
    public const string NEW_TYPE = 'new';

    public const string EXISTING_EVENT_PREFIX = 'existing:';

    public function index(Request $request, Vault $vault, Contact $contact): JsonResponse
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);
        $request->user()->authorize('markAsDeceased', $contact);

        return response()->json(new ContactDeceasedBlock(
            user: $request->user(),
            vault: $vault,
            contact: $contact,
        )->lifeEvents())->header('Cache-Control', 'private, no-store');
    }

    public function create(Request $request, Vault $vault, Contact $contact): RedirectResponse
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);

        $request->validate([
            ...$this->dateRules(),
            'reminders' => ['array'],
            'reminders.*' => ['string', Rule::in([MarkContactAsDeceased::KEEP, MarkContactAsDeceased::SUSPEND])],
            'life_event' => ['boolean'],
            'life_event_type' => ['nullable', 'string', 'required_if_accepted:life_event'],
            'life_event_type_name' => ['nullable', 'string', 'max:255', 'required_if:life_event_type,'.self::NEW_TYPE],
            'remembrance' => ['boolean'],
        ]);

        $type = $request->boolean('life_event') ? $request->string('life_event_type')->toString() : null;

        $linksExistingEvent = $type !== null && str_starts_with($type, self::EXISTING_EVENT_PREFIX);

        try {
            new MarkContactAsDeceased(
                user: $request->user(),
                contact: $contact,
                date: $this->date($request),
                reminderChoices: $request->array('reminders'),
                lifeEventTypeId: $type !== null && $type !== self::NEW_TYPE && ! $linksExistingEvent ? $type : null,
                newLifeEventTypeName: $type === self::NEW_TYPE ? $request->string('life_event_type_name')->toString() : null,
                remembrance: $request->boolean('remembrance'),
                existingLifeEventId: $linksExistingEvent ? substr($type, strlen(self::EXISTING_EVENT_PREFIX)) : null,
            )->execute();
        } catch (ContactDeathIsNotValid $e) {
            return back()->withInput()->withErrors([$e->field ?? 'deceased' => $e->getMessage()]);
        } catch (AuthorizationException|LifeEventTypeIsNotAvailable|ReminderIsNotValid $e) {
            return back()->withInput()->withErrors(['deceased' => $e->getMessage()]);
        }

        return redirect()->route('contacts.show', ['vault' => $vault, 'contact' => $contact])
            ->with('status', __(':name is marked as deceased.', ['name' => $contact->name]))
            ->with('status_description', __('Their information, relationships and history are kept.'));
    }

    public function update(Request $request, Vault $vault, Contact $contact): RedirectResponse
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);

        $request->validate($this->dateRules());

        try {
            new UpdateContactDeath(
                user: $request->user(),
                contact: $contact,
                date: $this->date($request),
            )->execute();
        } catch (ContactDeathIsNotValid|ReminderIsNotValid $e) {
            return back()->withInput()->withErrors(['date' => $e->getMessage()]);
        }

        return redirect()->route('contacts.show', ['vault' => $vault, 'contact' => $contact])
            ->with('status', __('The date of death of :name is saved.', ['name' => $contact->name]));
    }

    public function destroy(Request $request, Vault $vault, Contact $contact): RedirectResponse
    {
        abort_unless($contact->isReachableThrough($request->user(), $vault), 404);

        $request->validate([
            'restore' => ['array'],
            'restore.*' => ['string'],
            'suspend_remembrance' => ['boolean'],
        ]);

        try {
            new RemoveContactDeceasedStatus(
                user: $request->user(),
                contact: $contact,
                restore: array_values($request->array('restore')),
                suspendRemembrance: $request->boolean('suspend_remembrance'),
            )->execute();
        } catch (ContactDeathIsNotValid $e) {
            return back()->withInput()->withErrors(['deceased' => $e->getMessage()]);
        }

        return redirect()->route('contacts.show', ['vault' => $vault, 'contact' => $contact])
            ->with('status', __(':name is no longer marked as deceased.', ['name' => $contact->name]));
    }

    /** @return array<string, list<string>> */
    private function dateRules(): array
    {
        return [
            'day' => ['nullable', 'integer', 'between:1,31'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:1000,9999'],
        ];
    }

    private function date(Request $request): DeathDate
    {
        return new DeathDate(
            day: $request->filled('day') ? $request->integer('day') : null,
            month: $request->filled('month') ? $request->integer('month') : null,
            year: $request->filled('year') ? $request->integer('year') : null,
        );
    }
}
