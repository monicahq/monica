<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\ContactDeathIsNotValid;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Show a contact as living again, in one operation: the state and the date are cleared, the reminders
 * the death suspended come back as chosen, and the yearly reminder on the anniversary is optionally
 * suspended. Life events and every reminder stopped for another reason stay as they are.
 */
class RemoveContactDeceasedStatus
{
    /** @var Collection<int, Reminder> */
    private Collection $toRestore;

    /** @param  list<string>|null  $restore */
    public function __construct(
        private readonly User $user,
        private Contact $contact,
        private readonly ?array $restore = null,
        private readonly bool $suspendRemembrance = true,
    ) {}

    public function execute(): Contact
    {
        DB::transaction(function (): void {
            $this->contact = Contact::query()->lockForUpdate()->findOrFail($this->contact->id);
            $this->validate();

            $this->contact->fill([
                'is_deceased' => false,
                'deceased_on' => null,
                'deceased_date_precision' => null,
                'deceased_year_is_unknown' => false,
            ])->save();

            $this->restoreReminders();
            $this->suspendRemembrance();
        });

        $this->log();

        return $this->contact->refresh();
    }

    /** @return Collection<int, Reminder> */
    public static function suspendedByTheDeathOf(Contact $contact): Collection
    {
        return Reminder::query()
            ->where('account_id', $contact->account_id)
            ->where('remindable_type', $contact->getMorphClass())
            ->where('remindable_id', $contact->id)
            ->where('is_active', false)
            ->where('inactive_reason', ReminderInactiveReasonEnum::ContactDeceased)
            ->when($contact->remembrance_reminder_id !== null, fn ($query) => $query->whereKeyNot($contact->remembrance_reminder_id))
            ->orderBy('id')
            ->get();
    }

    private function validate(): void
    {
        if ($this->contact->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This contact is in another account.');
        }

        if (! $this->contact->is_deceased) {
            throw new ContactDeathIsNotValid(__(':name is not marked as deceased.', ['name' => $this->contact->name]));
        }

        $suspended = self::suspendedByTheDeathOf($this->contact);

        if ($this->restore === null) {
            $this->toRestore = $suspended;

            return;
        }

        foreach ($this->restore as $uuid) {
            if (! $suspended->contains('uuid', $uuid)) {
                throw new ModelNotFoundException('This reminder was not suspended by the death of this contact.');
            }
        }

        $this->toRestore = $suspended->whereIn('uuid', $this->restore)->values();
    }

    private function restoreReminders(): void
    {
        foreach ($this->toRestore as $reminder) {
            new ReactivateReminders(
                user: $this->user,
                subject: $reminder,
                reason: ReminderInactiveReasonEnum::ContactDeceased,
                writesToLog: false,
            )->execute();
        }
    }

    private function suspendRemembrance(): void
    {
        $remembrance = $this->contact->ownedRemembranceReminder();

        if (! $this->suspendRemembrance || ! $remembrance instanceof Reminder) {
            return;
        }

        new DeactivateReminders(
            user: $this->user,
            subject: $remembrance,
            reason: ReminderInactiveReasonEnum::ContactDeceased,
            writesToLog: false,
        )->execute();
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::ContactDeceasedStatusRemoval,
            vault: $this->contact->vault,
            parameters: ['name' => $this->contact->name],
            loggable: $this->contact,
        );
    }
}
