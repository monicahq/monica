<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Controllers\App\Vaults;

use App\Actions\CreateLifeEvent;
use App\Enums\LifeEventSourceEnum;
use App\Exceptions\DateFallsOutsideItsCalendar;
use App\Exceptions\FieldIsRequired;
use App\Exceptions\FieldValueIsNotUnique;
use App\Exceptions\LifeEventCannotBeInPerson;
use App\Exceptions\LifeEventPeriodIsInvalid;
use App\Exceptions\LifeEventTypeIsNotAvailable;
use App\Exceptions\NotEnoughRepetitions;
use App\Exceptions\NotEnoughStorageLeft;
use App\Exceptions\TooManyRepetitions;
use App\Helpers\LifeEventTimeline;
use App\Http\Controllers\Controller;
use App\Http\Requests\SaveLifeEventRequest;
use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\Vault;
use App\ViewModels\Vaults\LifeEventDetailsViewModel;
use App\ViewModels\Vaults\VaultLifeEventFormViewModel;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VaultLifeEventController extends Controller
{
    public function new(Request $request, Vault $vault): View
    {
        $viewModel = new VaultLifeEventFormViewModel(
            user: $request->user(),
            vault: $vault,
        );

        abort_if($viewModel->lifeEventForm() === null, 404);

        return view('app.vaults.life-events.new', [
            'viewModel' => $viewModel,
        ]);
    }

    public function show(Request $request, Vault $vault, LifeEvent $lifeEvent): View
    {
        return view('app.vaults._life-event-details', [
            'viewModel' => new LifeEventDetailsViewModel(
                user: $request->user(),
                vault: $vault,
                lifeEvent: $lifeEvent,
            ),
        ]);
    }

    public function create(SaveLifeEventRequest $request, Vault $vault): RedirectResponse
    {
        $validated = [
            ...$request->validated(),
            ...$request->validate(['contact_id' => [Rule::requiredIf(! $request->boolean('user_was_there')), 'nullable', 'integer']]),
        ];

        try {
            $contact = Contact::query()
                ->where('vault_id', $vault->id)
                ->when(
                    isset($validated['contact_id']),
                    fn (Builder $query): Builder => $query->whereKey($validated['contact_id']),
                    fn (Builder $query): Builder => $query->where('is_me', true),
                )
                ->firstOrFail();
        } catch (ModelNotFoundException) {
            abort(404);
        }

        $lifeEventType = $request->lifeEventType();

        $fieldInput = $request->fieldInput($lifeEventType->structure?->publishedVersion);

        try {
            $lifeEvent = new CreateLifeEvent(
                user: $request->user(),
                vault: $vault,
                contact: $contact,
                lifeEventType: $lifeEventType,
                happenedOn: CarbonImmutable::parse($validated['happened_on']),
                endedOn: isset($validated['ended_on']) ? CarbonImmutable::parse($validated['ended_on']) : null,
                title: $validated['title'] ?? null,
                narrative: $validated['narrative'] ?? null,
                location: $validated['location'] ?? null,
                durationInMinutes: isset($validated['duration_in_minutes']) ? (int) $validated['duration_in_minutes'] : null,
                participants: $request->participants($contact)->all(),
                values: $fieldInput['values'],
                yearIsUnknown: $fieldInput['yearIsUnknown'],
                monthIsUnknown: $fieldInput['monthIsUnknown'],
                calendars: $fieldInput['calendars'],
                createdFrom: LifeEventSourceEnum::Dashboard,
                userWasThere: $request->boolean('user_was_there'),
                inPerson: $request->inPerson(),
                suggestInPerson: ! $request->answersInPerson(),
            )->execute();
        } catch (LifeEventCannotBeInPerson $e) {
            return back()->withInput()->withErrors(['is_in_person' => $e->getMessage()]);
        } catch (LifeEventPeriodIsInvalid $e) {
            return back()->withInput()->withErrors(['ended_on' => $e->getMessage()]);
        } catch (LifeEventTypeIsNotAvailable $e) {
            return back()->withInput()->withErrors(['life_event_type_id' => $e->getMessage()]);
        } catch (AuthorizationException $e) {
            return back()->withInput()->withErrors(['user_was_there' => $e->getMessage()]);
        } catch (DateFallsOutsideItsCalendar|FieldIsRequired|FieldValueIsNotUnique|NotEnoughRepetitions|NotEnoughStorageLeft|TooManyRepetitions $e) {
            return back()->withInput()->withErrors(['fields' => $e->getMessage()]);
        }

        $slice = LifeEventTimeline::sliceOf($lifeEvent->happened_on, CarbonImmutable::now($request->user()->timezone)->startOfDay());

        return redirect()->route('vaults.show', ['vault' => $vault, 'slice' => $slice])
            ->with('status', __(':type, :date, is on the timeline of :names.', $lifeEvent->confirmationParts($request->user())))
            ->with('lifeEventJustAdded', $lifeEvent->id);
    }
}
