<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\GettingStartedStepEnum;
use App\Enums\RhythmFrequencyEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\RhythmIsNotValid;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Turn Keep in touch on for a contact, at the rhythm the user chose. Until the contact has a Last in
 * touch, the suggestion counts from today.
 */
class CreateContactRhythm
{
    private ContactRhythm $rhythm;

    public function __construct(
        private readonly User $user,
        private readonly Contact $contact,
        private readonly RhythmFrequencyEnum $frequency,
        private readonly ?int $days = null,
    ) {}

    public function execute(): ContactRhythm
    {
        $this->validate();
        $this->create();
        $this->log();
        $this->completeGettingStartedStep();

        return $this->rhythm;
    }

    private function validate(): void
    {
        if ($this->contact->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This contact is in another account.');
        }

        $this->user->authorize('keepInTouch', $this->contact);

        if ($this->frequency === RhythmFrequencyEnum::Days && ($this->days === null || $this->days < 1 || $this->days > RhythmFrequencyEnum::MAXIMUM_DAYS)) {
            throw new RhythmIsNotValid(trans_choice('Choose a number of days between 1 and :count.|Choose a number of days between 1 and :count.', RhythmFrequencyEnum::MAXIMUM_DAYS), 'days');
        }
    }

    private function create(): void
    {
        [$count, $unit] = $this->frequency->interval($this->days ?? 1);

        $this->rhythm = ContactRhythm::query()->firstOrCreate(
            ['contact_id' => $this->contact->id],
            [
                'interval_count' => $count,
                'interval_unit' => $unit,
                'started_on' => CarbonImmutable::now($this->user->timezone)->toDateString(),
            ],
        );

        if (! $this->rhythm->wasRecentlyCreated) {
            throw new RhythmIsNotValid(__('Keep in touch is already on for :name.', ['name' => $this->contact->name]), 'frequency');
        }
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::ContactRhythmCreation,
            vault: $this->contact->vault,
            parameters: ['name' => $this->contact->name, 'frequency' => $this->frequency->wording($this->days ?? 1)],
            loggable: $this->contact,
        );
    }

    private function completeGettingStartedStep(): void
    {
        new CompleteGettingStartedStep(user: $this->user, step: GettingStartedStepEnum::FirstKeepInTouch)->execute();
    }
}
