<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\UserActionEnum;
use App\Exceptions\ContactDeathIsNotValid;
use App\Helpers\DeathDate;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Change or clear the date of death of a contact marked as deceased, moving the yearly reminder on the
 * anniversary with it.
 */
class UpdateContactDeath
{
    /** @param  list<string>|null  $dateParts */
    public function __construct(
        private readonly User $user,
        private Contact $contact,
        private DeathDate $date,
        private readonly ?array $dateParts = null,
    ) {}

    public function execute(): Contact
    {
        DB::transaction(function (): void {
            $this->contact = Contact::query()->lockForUpdate()->findOrFail($this->contact->id);
            $this->retainOmittedDateParts();
            $this->validate();

            if ($this->dateParts === []) {
                return;
            }

            $hadAnniversary = DeathDate::of($this->contact)->hasDayAndMonth();
            $this->contact->fill($this->date->columns())->save();

            new MoveRemembranceReminder(user: $this->user, contact: $this->contact, date: $this->date, reactivate: ! $hadAnniversary)->execute();
        });

        if ($this->dateParts !== []) {
            $this->log();
        }

        return $this->contact->refresh();
    }

    private function retainOmittedDateParts(): void
    {
        if ($this->dateParts === null) {
            return;
        }

        $current = DeathDate::of($this->contact);
        $this->date = new DeathDate(
            day: in_array('day', $this->dateParts, true) ? $this->date->day : $current->day,
            month: in_array('month', $this->dateParts, true) ? $this->date->month : $current->month,
            year: in_array('year', $this->dateParts, true) ? $this->date->year : $current->year,
        );
    }

    private function validate(): void
    {
        if ($this->contact->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This contact is in another account.');
        }

        if (! $this->contact->is_deceased) {
            throw new ContactDeathIsNotValid(__(':name is not marked as deceased.', ['name' => $this->contact->name]));
        }

        if ($this->dateParts === []) {
            return;
        }

        $refusal = $this->date->refusal(
            birthday: $this->contact->birthday,
            today: CarbonImmutable::now($this->user->timezone)->startOfDay(),
        );

        if ($refusal !== null) {
            throw new ContactDeathIsNotValid($refusal, field: 'date');
        }
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::ContactDeathUpdate,
            vault: $this->contact->vault,
            parameters: ['name' => $this->contact->name],
            loggable: $this->contact,
        );
    }
}
