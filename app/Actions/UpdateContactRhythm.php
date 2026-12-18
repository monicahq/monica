<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\RhythmFrequencyEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\RhythmIsNotValid;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Change how often the user wants to see a contact. The day it was turned on and any snooze stay as
 * they were.
 */
class UpdateContactRhythm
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
        $this->update();
        $this->log();

        return $this->rhythm;
    }

    private function validate(): void
    {
        if ($this->contact->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This contact is in another account.');
        }

        $this->user->authorize('keepInTouch', $this->contact);

        $this->rhythm = $this->contact->rhythm()->firstOr(fn (): never => throw new ModelNotFoundException('Keep in touch is off for this contact.'));

        if ($this->frequency === RhythmFrequencyEnum::Days && ($this->days === null || $this->days < 1 || $this->days > RhythmFrequencyEnum::MAXIMUM_DAYS)) {
            throw new RhythmIsNotValid(trans_choice('Choose a number of days between 1 and :count.|Choose a number of days between 1 and :count.', RhythmFrequencyEnum::MAXIMUM_DAYS), 'days');
        }
    }

    private function update(): void
    {
        [$count, $unit] = $this->frequency->interval($this->days ?? 1);

        $this->rhythm->interval_count = $count;
        $this->rhythm->interval_unit = $unit;
        $this->rhythm->save();
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::ContactRhythmUpdate,
            vault: $this->contact->vault,
            parameters: ['name' => $this->contact->name, 'frequency' => $this->frequency->wording($this->days ?? 1)],
            loggable: $this->contact,
        );
    }
}
