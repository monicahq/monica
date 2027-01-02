<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\DatePrecisionEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\LifeEventCannotBeInPerson;
use App\Exceptions\LifeEventPeriodIsInvalid;
use App\Exceptions\LifeEventTypeIsNotAvailable;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\LifeEventType;
use App\Models\StructureVersion;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Correct a life event from the page of one of the people who were there, or from outside through
 * the API or MCP: what happened, when, who else was there and what was written down about it.
 */
class UpdateLifeEvent
{
    use RecountsLifeEvents;

    private StructureVersion $version;

    private ?CarbonImmutable $lastDay;

    /**
     * @param  list<Contact>  $participants  the other people who were there, in the order they were chosen
     * @param  array<int, mixed>|null  $values  the custom field values, keyed by field id, uploads included; null leaves every value as it is
     * @param  array<int, int>  $removedFieldIds  the file fields somebody removed, whose file goes with them
     * @param  array<int, int>  $keptFieldIds  the fields whose value stays as it is whatever $values says, such as the sensitive ones the caller cannot see
     * @param  bool  $removesAFileSentEmpty  whether a file field sent empty loses its file and one left out keeps it, as the API asks
     * @param  bool  $changesInPerson  whether the caller sent an answer at all, so that leaving it out keeps what is saved and sending null clears it
     * @param  bool|null  $inPerson  the new answer, which is only kept when the user was there with somebody else
     * @param  bool  $changesEndedOn  whether the caller sent an end date at all, so that leaving it out keeps what is saved and sending null removes it
     * @param  CarbonImmutable|null  $endedOn  the new last day, null for a single day; the first day again means a single day too
     * @param  array<int, bool>  $yearIsUnknown  the dates whose year nobody knows, keyed by field id
     * @param  array<int, bool>  $monthIsUnknown  the dates reduced to a year, keyed by field id
     * @param  array<int, string|null>  $calendars  the calendar each recurring date is written in, keyed by field id
     */
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly Contact $contact,
        private readonly LifeEvent $lifeEvent,
        private readonly LifeEventType $lifeEventType,
        private readonly CarbonImmutable $happenedOn,
        private readonly bool $userWasThere,
        private readonly ?string $title = null,
        private readonly ?string $narrative = null,
        private readonly ?string $location = null,
        private readonly ?int $durationInMinutes = null,
        private readonly array $participants = [],
        private readonly ?array $values = [],
        private readonly array $removedFieldIds = [],
        private readonly array $keptFieldIds = [],
        private readonly bool $removesAFileSentEmpty = false,
        private readonly bool $changesInPerson = false,
        private readonly ?bool $inPerson = null,
        private readonly bool $changesEndedOn = false,
        private readonly ?CarbonImmutable $endedOn = null,
        private readonly array $yearIsUnknown = [],
        private readonly array $monthIsUnknown = [],
        private readonly array $calendars = [],
    ) {}

    public function execute(): LifeEvent
    {
        $before = $this->contactIds();

        $this->validate($before);

        $changesType = $this->lifeEvent->life_event_type_id !== $this->lifeEventType->id;

        DB::transaction(function () use ($before, $changesType): void {
            if ($changesType) {
                $this->moveToTheNewType();
            }

            $this->lifeEvent->update([
                'happened_on' => $this->happenedOn->toDateString(),
                'ended_on' => $this->lastDay?->toDateString(),
                'title' => $this->title,
                'narrative' => $this->narrative,
                'location' => $this->location,
                'duration_in_minutes' => $this->durationInMinutes,
                'user_was_there' => $this->userWasThere,
            ]);

            $this->syncParticipants();

            $this->lifeEvent->update(['is_in_person' => $this->inPersonAnswer()]);

            FieldValue::query()
                ->where('valuable_type', $this->lifeEvent->getMorphClass())
                ->where('valuable_id', $this->lifeEvent->id)
                ->whereIn('field_id', $this->removedFieldIds)
                ->get()
                ->each(fn (FieldValue $value) => new DestroyFieldValue(user: $this->user, fieldValue: $value)->execute());

            if ($this->values !== null || $changesType) {
                foreach ($this->version->assembly as $section) {
                    new SetFieldValues(
                        user: $this->user,
                        record: $this->lifeEvent,
                        section: $section,
                        values: $this->values ?? [],
                        keptFieldIds: $changesType ? [] : $this->keptFieldIds,
                        removesAFileSentEmpty: ! $changesType && $this->removesAFileSentEmpty,
                        yearIsUnknown: $this->yearIsUnknown,
                        monthIsUnknown: $this->monthIsUnknown,
                        calendars: $this->calendars,
                    )->execute();
                }
            }

            $this->recountLifeEventsOf([...$before, ...$this->contactIds()]);
        });

        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::LifeEventUpdate,
            vault: $this->vault,
            parameters: [
                'type' => $this->lifeEventType->name,
                'name' => $this->contact->name,
            ],
            loggable: $this->lifeEvent,
        );

        return $this->lifeEvent->refresh();
    }

    /** @param  array<int, int>  $participantIds */
    private function validate(array $participantIds): void
    {
        if ($this->vault->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This vault is in another account.');
        }

        if ($this->lifeEvent->account_id !== $this->user->account_id || $this->lifeEvent->vault_id !== $this->vault->id) {
            throw new ModelNotFoundException('This life event is in another vault.');
        }

        if (! in_array($this->contact->id, $participantIds, true)) {
            throw new ModelNotFoundException('This contact did not take part in the life event.');
        }

        foreach ($this->participants as $participant) {
            if ($participant->account_id !== $this->user->account_id || $participant->vault_id !== $this->vault->id) {
                throw new ModelNotFoundException('This participant is in another vault.');
            }
        }

        if ($this->lifeEventType->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This life event type is in another account.');
        }

        $this->lastDay = $this->validLastDay();

        if (! $this->userWasThere) {
            $this->user->authorize('recordAbsence', $this->contact);
            $this->user->authorize('recordAbsence', $this->subject());
        }

        if ($this->lifeEvent->life_event_type_id === $this->lifeEventType->id) {
            $this->version = $this->lifeEvent->structureVersion;

            return;
        }

        if (! $this->lifeEventType->is_active) {
            throw new LifeEventTypeIsNotAvailable(__('That life event type can no longer be chosen.'));
        }

        $version = $this->lifeEventType->structure?->publishedVersion;

        if (! $version instanceof StructureVersion) {
            throw new ModelNotFoundException('This life event type publishes no structure.');
        }

        $this->version = $version;
    }

    private function validLastDay(): ?CarbonImmutable
    {
        $saved = $this->lifeEvent->ended_on;
        $lastDay = $this->changesEndedOn ? $this->endedOn : $saved;

        if (! $lastDay instanceof CarbonImmutable) {
            return null;
        }

        if ($lastDay->toDateString() < $this->happenedOn->toDateString()) {
            throw new LifeEventPeriodIsInvalid(__('The end date cannot be before the start date.'));
        }

        if ($this->lifeEvent->date_precision !== DatePrecisionEnum::Day && $lastDay->toDateString() !== $saved?->toDateString()) {
            throw new LifeEventPeriodIsInvalid(__('An end date needs a start date known to the day.'));
        }

        return $lastDay->toDateString() === $this->happenedOn->toDateString() ? null : $lastDay;
    }

    /** The saved answer survives a change of type and of people, and is dropped once the user is no longer there with somebody else. */
    private function inPersonAnswer(): ?bool
    {
        $metSomebody = $this->userWasThere
            && Contact::query()
                ->whereKey($this->contactIds())
                ->where('is_me', false)
                ->exists();

        if (! $metSomebody) {
            if ($this->changesInPerson && $this->inPerson === true) {
                throw new LifeEventCannotBeInPerson(__('You can only say you met in person when you were there with somebody else.'));
            }

            return null;
        }

        return $this->changesInPerson ? $this->inPerson : $this->lifeEvent->is_in_person;
    }

    private function moveToTheNewType(): void
    {
        FieldValueRow::query()
            ->where('valuable_type', $this->lifeEvent->getMorphClass())
            ->where('valuable_id', $this->lifeEvent->id)
            ->get()
            ->each(fn (FieldValueRow $row) => new DestroyFieldValueRow(user: $this->user, row: $row)->execute());

        FieldValue::query()
            ->where('valuable_type', $this->lifeEvent->getMorphClass())
            ->where('valuable_id', $this->lifeEvent->id)
            ->get()
            ->each(fn (FieldValue $value) => new DestroyFieldValue(user: $this->user, fieldValue: $value)->execute());

        StructureVersion::query()
            ->whereKey($this->lifeEvent->structure_version_id)
            ->where('record_count', '>', 0)
            ->decrement('record_count');

        $this->version->increment('record_count');

        $this->lifeEvent->update([
            'life_event_type_id' => $this->lifeEventType->id,
            'structure_version_id' => $this->version->id,
        ]);
    }

    private function syncParticipants(): void
    {
        $people = collect([$this->contact, ...$this->participants])
            ->reject(fn (Contact $person): bool => $person->is_me && $person->id !== $this->contact->id);

        $me = Contact::query()->where('vault_id', $this->vault->id)->where('is_me', true)->first();

        if ($this->userWasThere && $me instanceof Contact) {
            $people->push($me);
        }

        $people = $people->unique('id')->values();

        LifeEventParticipant::query()
            ->where('life_event_id', $this->lifeEvent->id)
            ->where('participant_type', Contact::class)
            ->whereNotIn('participant_id', $people->pluck('id'))
            ->whereIn('participant_id', Contact::query()->where('vault_id', $this->vault->id)->select('id'))
            ->delete();

        foreach ($people as $position => $person) {
            LifeEventParticipant::query()->updateOrCreate([
                'life_event_id' => $this->lifeEvent->id,
                'participant_type' => $person->getMorphClass(),
                'participant_id' => $person->id,
            ], [
                'account_id' => $this->user->account_id,
                'position' => $position,
            ]);
        }

        $this->lifeEvent->update(['participant_count' => $this->lifeEvent->participants()->count()]);
    }

    private function subject(): Contact
    {
        $subjectId = LifeEventParticipant::query()
            ->where('life_event_id', $this->lifeEvent->id)
            ->where('participant_type', Contact::class)
            ->orderBy('position')
            ->value('participant_id');

        return Contact::withTrashed()->findOrFail($subjectId);
    }

    /** @return array<int, int> */
    private function contactIds(): array
    {
        return LifeEventParticipant::query()
            ->where('life_event_id', $this->lifeEvent->id)
            ->where('participant_type', Contact::class)
            ->pluck('participant_id')
            ->all();
    }
}
