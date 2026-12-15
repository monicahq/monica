<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\RhythmFrequencyEnum;
use App\Helpers\KeepInTouchSnapshot;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Undo a move on the Keep in touch board: put back the rhythm a contact had, with the day it started
 * and its snooze, or remove the one the move gave them. The rhythm actions it calls write the account
 * log.
 */
class RestoreContactKeepInTouch
{
    public function __construct(
        private readonly User $user,
        private readonly Contact $contact,
        private readonly KeepInTouchSnapshot $snapshot,
    ) {}

    public function execute(): ?ContactRhythm
    {
        $this->validate();

        DB::transaction(fn () => $this->restore());

        return $this->contact->rhythm()->first();
    }

    private function validate(): void
    {
        if ($this->contact->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This contact is in another account.');
        }

        if ($this->snapshot->contactId !== $this->contact->id) {
            throw new ModelNotFoundException('This snapshot belongs to another contact.');
        }
    }

    private function restore(): void
    {
        $hasRhythm = $this->contact->rhythm()->exists();

        if ($this->snapshot->frequency === null) {
            if ($hasRhythm) {
                new DestroyContactRhythm(user: $this->user, contact: $this->contact)->execute();
            }

            return;
        }

        $frequency = RhythmFrequencyEnum::from($this->snapshot->frequency);
        $days = $frequency === RhythmFrequencyEnum::Days ? $this->snapshot->intervalCount : null;

        $rhythm = $hasRhythm
            ? new UpdateContactRhythm(user: $this->user, contact: $this->contact, frequency: $frequency, days: $days)->execute()
            : new CreateContactRhythm(user: $this->user, contact: $this->contact, frequency: $frequency, days: $days)->execute();

        if ($this->snapshot->startedOn !== null) {
            $rhythm->started_on = CarbonImmutable::parse($this->snapshot->startedOn);
        }

        $rhythm->snoozed_until = $this->snapshot->snoozedUntil === null ? null : CarbonImmutable::parse($this->snapshot->snoozedUntil);
        $rhythm->save();
    }
}
