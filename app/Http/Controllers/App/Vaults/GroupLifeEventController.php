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
use App\Exceptions\TooManyRepetitions;
use App\Helpers\MeetingMode;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Group;
use App\Models\LifeEventType;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GroupLifeEventController extends Controller
{
    public function create(Request $request, Vault $vault, Group $group): RedirectResponse
    {
        $validated = $request->validate([
            'life_event_type_id' => ['required', 'integer'],
            'happened_on' => ['required', 'date'],
            'ended_on' => ['nullable', 'date'],
            'title' => ['nullable', 'string', 'max:255'],
            'narrative' => ['nullable', 'string', 'max:65535'],
            'participants' => ['required', 'array', 'min:1'],
            'participants.*' => ['integer', 'distinct'],
            'is_in_person' => ['nullable', Rule::in(['yes', 'no', 'unspecified'])],
        ], [
            'participants.required' => __('Tick at least one person who was there.'),
            'participants.min' => __('Tick at least one person who was there.'),
        ]);

        $lifeEventType = LifeEventType::query()
            ->where('account_id', $request->user()->account_id)
            ->findOrFail($validated['life_event_type_id']);

        $ids = array_map(intval(...), $validated['participants']);
        $found = Contact::query()->where('vault_id', $vault->id)->whereIn('id', $ids)->get()->keyBy('id');

        abort_unless($found->count() === count($ids), 404);

        $people = array_map(fn (int $id): Contact => $found[$id], $ids);

        try {
            $lifeEvent = new CreateLifeEvent(
                user: $request->user(),
                vault: $vault,
                contact: $people[0],
                lifeEventType: $lifeEventType,
                happenedOn: CarbonImmutable::parse($validated['happened_on']),
                endedOn: isset($validated['ended_on']) ? CarbonImmutable::parse($validated['ended_on']) : null,
                title: $validated['title'] ?? null,
                narrative: $validated['narrative'] ?? null,
                participants: array_slice($people, 1),
                createdFrom: LifeEventSourceEnum::Group,
                group: $group,
                inPerson: MeetingMode::answer($validated['is_in_person'] ?? null),
                suggestInPerson: ! $request->has('is_in_person'),
            )->execute();
        } catch (LifeEventCannotBeInPerson $e) {
            return back()->withInput()->withErrors(['is_in_person' => $e->getMessage()]);
        } catch (LifeEventPeriodIsInvalid $e) {
            return back()->withInput()->withErrors(['ended_on' => $e->getMessage()]);
        } catch (DateFallsOutsideItsCalendar|LifeEventTypeIsNotAvailable|FieldIsRequired|FieldValueIsNotUnique|NotEnoughRepetitions|TooManyRepetitions $e) {
            return back()->withInput()->withErrors(['life_event_type_id' => $e->getMessage()]);
        }

        return redirect()->route('groups.show', ['vault' => $vault, 'group' => $group])
            ->with('status', __(':type, :date, is on the timeline of :names.', $lifeEvent->confirmationParts($request->user())))
            ->with('lifeEventJustAdded', $lifeEvent->id);
    }
}
