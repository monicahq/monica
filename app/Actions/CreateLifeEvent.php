<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\DatePrecisionEnum;
use App\Enums\GettingStartedStepEnum;
use App\Enums\LifeEventSourceEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\LifeEventCannotBeInPerson;
use App\Exceptions\LifeEventPeriodIsInvalid;
use App\Exceptions\LifeEventTypeIsNotAvailable;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Group;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\LifeEventType;
use App\Models\StructureVersion;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Record something that happened, from the page of one of the people who were there, from the vault
 * dashboard, from a group's page, or from outside through the API or MCP, and put it on the timeline of
 * every one of them. Recorded from a group's page, it also belongs to that group's history.
 */
class CreateLifeEvent
{
    use RecountsLifeEvents;

    private LifeEvent $lifeEvent;

    private StructureVersion $version;

    private bool $wasThere;

    /**
     * @param  list<Contact>  $participants  the other people who were there, in the order they were chosen
     * @param  array<int, mixed>  $values  the custom field values, keyed by field id, uploads included
     * @param  bool|null  $userWasThere  null when nobody said, and then the user was there when their own contact is among the people
     * @param  bool|null  $inPerson  the answer to whether the user met the people in person, null for unspecified; only kept when the user was there with somebody else
     * @param  bool  $suggestInPerson  whether to take the type's own suggestion when nobody answered, which only the ways in that ask the question do
     * @param  CarbonImmutable|null  $endedOn  the last day of a period, null for a single day; the first day again means a single day too
     * @param  array<int, bool>  $yearIsUnknown  the dates whose year nobody knows, keyed by field id
     * @param  array<int, bool>  $monthIsUnknown  the dates reduced to a year, keyed by field id
     * @param  array<int, string|null>  $calendars  the calendar each recurring date is written in, keyed by field id
     */
    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly Contact $contact,
        private readonly LifeEventType $lifeEventType,
        private readonly CarbonImmutable $happenedOn,
        private readonly ?string $title = null,
        private readonly ?string $narrative = null,
        private readonly ?string $location = null,
        private readonly ?int $durationInMinutes = null,
        private readonly array $participants = [],
        private readonly array $values = [],
        private readonly LifeEventSourceEnum $createdFrom = LifeEventSourceEnum::Contact,
        private readonly ?Group $group = null,
        private readonly ?bool $userWasThere = null,
        private readonly DatePrecisionEnum $datePrecision = DatePrecisionEnum::Day,
        private readonly ?bool $inPerson = null,
        private readonly bool $suggestInPerson = false,
        private readonly ?CarbonImmutable $endedOn = null,
        private readonly array $yearIsUnknown = [],
        private readonly array $monthIsUnknown = [],
        private readonly array $calendars = [],
    ) {}

    public function execute(): LifeEvent
    {
        $this->validate();

        $people = $this->people();

        DB::transaction(function () use ($people): void {
            $this->create($people->count(), $people->contains(fn (Contact $person): bool => ! $person->is_me));

            foreach ($people as $position => $person) {
                LifeEventParticipant::query()->create([
                    'account_id' => $this->user->account_id,
                    'life_event_id' => $this->lifeEvent->id,
                    'participant_type' => $person->getMorphClass(),
                    'participant_id' => $person->id,
                    'position' => $position,
                ]);
            }

            $this->countOn($people->pluck('id')->all());

            if ($this->lifeEvent->is_in_person === true) {
                $this->recountLastSeenOf($people->pluck('id')->all());
            }

            $this->version->increment('record_count');

            foreach ($this->version->assembly as $section) {
                new SetFieldValues(
                    user: $this->user,
                    record: $this->lifeEvent,
                    section: $section,
                    values: $this->values,
                    yearIsUnknown: $this->yearIsUnknown,
                    monthIsUnknown: $this->monthIsUnknown,
                    calendars: $this->calendars,
                )->execute();
            }
        });

        $this->log();
        $this->completeGettingStartedStep();

        return $this->lifeEvent;
    }

    private function validate(): void
    {
        if ($this->vault->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This vault is in another account.');
        }

        if ($this->contact->account_id !== $this->user->account_id || $this->contact->vault_id !== $this->vault->id) {
            throw new ModelNotFoundException('This contact is in another vault.');
        }

        if ($this->endedOn?->startOfDay()->lessThan($this->happenedOn->startOfDay()) && $this->createdFrom !== LifeEventSourceEnum::Import) {
            throw new LifeEventPeriodIsInvalid(__('The end date cannot be before the start date.'));
        }

        foreach ($this->participants as $participant) {
            if ($participant->account_id !== $this->user->account_id || $participant->vault_id !== $this->vault->id) {
                throw new ModelNotFoundException('This participant is in another vault.');
            }
        }

        $this->wasThere = $this->userWasThere ?? collect([$this->contact, ...$this->participants])->contains(fn (Contact $person): bool => $person->is_me);

        if (! $this->wasThere) {
            $this->user->authorize('recordAbsence', $this->contact);
        }

        if ($this->group instanceof Group && ($this->group->account_id !== $this->user->account_id || $this->group->vault_id !== $this->vault->id)) {
            throw new ModelNotFoundException('This group is in another vault.');
        }

        if ($this->lifeEventType->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This life event type is in another account.');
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

    /** @return Collection<int, Contact> */
    private function people(): Collection
    {
        $people = collect([$this->contact, ...$this->participants])
            ->reject(fn (Contact $person): bool => $person->is_me && $person->id !== $this->contact->id);

        $me = Contact::query()->where('vault_id', $this->vault->id)->where('is_me', true)->first();

        if ($this->wasThere && $me instanceof Contact) {
            $people->push($me);
        }

        return $people->unique('id')->values();
    }

    private function create(int $participantCount, bool $metSomebody): void
    {
        $this->lifeEvent = LifeEvent::query()->create([
            'account_id' => $this->user->account_id,
            'vault_id' => $this->vault->id,
            'life_event_type_id' => $this->lifeEventType->id,
            'structure_version_id' => $this->version->id,
            'group_id' => $this->group?->id,
            'happened_on' => $this->happenedOn->toDateString(),
            'date_precision' => $this->datePrecision,
            'title' => $this->title,
            'narrative' => $this->narrative,
            'location' => $this->location,
            'duration_in_minutes' => $this->durationInMinutes,
            'created_from' => $this->createdFrom,
            'created_by_user_id' => $this->user->id,
            'participant_count' => $participantCount,
            'user_was_there' => $this->wasThere,
            'is_in_person' => $this->inPersonAnswer($metSomebody),
            'ended_on' => $this->lastDay()->greaterThan($this->happenedOn->startOfDay()) ? $this->lastDay()->toDateString() : null,
        ]);
    }

    /** An import may hold an end before the start, which is left out rather than losing the life event. */
    private function lastDay(): CarbonImmutable
    {
        $firstDay = $this->happenedOn->startOfDay();

        return $this->endedOn?->startOfDay()->max($firstDay) ?? $firstDay;
    }

    /** Somebody else has to have been there with the user for the question to mean anything. */
    private function inPersonAnswer(bool $metSomebody): ?bool
    {
        if (! $this->wasThere || ! $metSomebody) {
            if ($this->inPerson === true && $this->createdFrom !== LifeEventSourceEnum::Import) {
                throw new LifeEventCannotBeInPerson(__('You can only say you met in person when you were there with somebody else.'));
            }

            return null;
        }

        return $this->suggestInPerson ? $this->lifeEventType->is_in_person : $this->inPerson;
    }

    /** @param  array<int, int>  $contactIds */
    private function countOn(array $contactIds): void
    {
        $day = $this->happenedOn->startOfDay();

        Contact::query()->whereKey($contactIds)->increment('life_event_count');

        Contact::query()
            ->whereKey($contactIds)
            ->where(fn (Builder $query): Builder => $query->whereNull('last_life_event_at')->orWhere('last_life_event_at', '<', $day))
            ->update(['last_life_event_at' => $day]);

        if (! $this->wasThere || $day->isFuture()) {
            return;
        }

        $lastInTouch = $this->datePrecision === DatePrecisionEnum::Day ? $this->lastDay()->min(CarbonImmutable::today()) : $day;

        Contact::query()
            ->whereKey($contactIds)
            ->where(fn (Builder $query): Builder => $query->whereNull('last_interaction_at')->orWhere('last_interaction_at', '<', $lastInTouch))
            ->update(['last_interaction_at' => $lastInTouch]);
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::LifeEventCreation,
            vault: $this->vault,
            parameters: [
                'type' => $this->lifeEventType->name,
                'name' => $this->contact->name,
            ],
            loggable: $this->lifeEvent,
        );
    }

    private function completeGettingStartedStep(): void
    {
        new CompleteGettingStartedStep(user: $this->user, step: GettingStartedStepEnum::FirstLifeEvent)->execute();
    }
}
