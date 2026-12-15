<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\KeepInTouchLaneEnum;
use App\Exceptions\RhythmIsNotValid;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Put a contact in another lane of the Keep in touch board: give them a rhythm, change it, or remove
 * it. Moving between two rhythms also ends a snooze, since the move is a fresh decision about them.
 * The rhythm actions it calls write the account log.
 */
class MoveContactToKeepInTouchLane
{
    public function __construct(
        private readonly User $user,
        private readonly Contact $contact,
        private readonly KeepInTouchLaneEnum $lane,
    ) {}

    public function execute(): ?ContactRhythm
    {
        $this->validate();

        $current = KeepInTouchLaneEnum::fromRhythm($this->contact->rhythm);

        if ($current !== $this->lane) {
            DB::transaction(fn () => $this->move($current));
        }

        return $this->contact->rhythm()->first();
    }

    private function validate(): void
    {
        if ($this->contact->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This contact is in another account.');
        }

        if (! $this->lane->acceptsCards()) {
            throw new RhythmIsNotValid(__('A number of days is chosen on the person’s page.'), 'lane');
        }
    }

    private function move(KeepInTouchLaneEnum $current): void
    {
        $frequency = $this->lane->frequency();

        if ($frequency === null) {
            new DestroyContactRhythm(user: $this->user, contact: $this->contact)->execute();

            return;
        }

        if ($current === KeepInTouchLaneEnum::Undecided) {
            new CreateContactRhythm(user: $this->user, contact: $this->contact, frequency: $frequency)->execute();

            return;
        }

        $wasSnoozed = $this->contact->rhythm?->snoozed_until !== null;

        new UpdateContactRhythm(user: $this->user, contact: $this->contact, frequency: $frequency)->execute();

        if ($wasSnoozed) {
            new CancelContactRhythmSnooze(user: $this->user, contact: $this->contact)->execute();
        }
    }
}
