<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Bring a snoozed suggestion back at once, so the contact reads as the rhythm alone says.
 */
class CancelContactRhythmSnooze
{
    private ContactRhythm $rhythm;

    public function __construct(
        private readonly User $user,
        private readonly Contact $contact,
    ) {}

    public function execute(): ContactRhythm
    {
        $this->validate();
        $this->cancel();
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
    }

    private function cancel(): void
    {
        $this->rhythm->snoozed_until = null;
        $this->rhythm->save();
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::ContactRhythmSnoozeCancellation,
            vault: $this->contact->vault,
            parameters: ['name' => $this->contact->name],
            loggable: $this->contact,
        );
    }
}
