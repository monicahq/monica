<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Exceptions\RhythmIsNotValid;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Hide the suggestion to reconnect with a contact until a day. Nothing else moves: not Last in
 * touch, not the rhythm, not the date the contact would have come up on.
 */
class SnoozeContactRhythm
{
    private ContactRhythm $rhythm;

    public function __construct(
        private readonly User $user,
        private readonly Contact $contact,
        private readonly string $until,
    ) {}

    public function execute(): ContactRhythm
    {
        $this->validate();
        $this->snooze();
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

        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $this->until, $parts) !== 1 || ! checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
            throw new RhythmIsNotValid(__('This is not a date.'), 'until');
        }

        if ($this->until <= CarbonImmutable::now($this->user->timezone)->toDateString()) {
            throw new RhythmIsNotValid(__('Choose a day after today.'), 'until');
        }
    }

    private function snooze(): void
    {
        $this->rhythm->fill(['snoozed_until' => $this->until])->save();
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::ContactRhythmSnooze,
            vault: $this->contact->vault,
            parameters: ['name' => $this->contact->name, 'date' => $this->until],
            loggable: $this->contact,
        );
    }
}
