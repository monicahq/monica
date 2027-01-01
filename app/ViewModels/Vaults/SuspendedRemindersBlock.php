<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\ReminderInactiveReasonEnum;
use App\Helpers\DeathDate;
use App\Models\Contact;
use App\Models\Reminder;
use App\Models\Vault;

/**
 * The reminders about a contact that are stopped, listed after the active ones with the reason, and
 * the way to reactivate those the death of the contact suspended.
 */
class SuspendedRemindersBlock
{
    public function __construct(
        private readonly Vault $vault,
        private readonly Contact $contact,
    ) {}

    /** @return list<array{uuid: string, title: string, detail: string, reason: string, url: string, reactivateUrl: string|null}> */
    public function rows(): array
    {
        return once(fn (): array => Reminder::query()
            ->where('account_id', $this->contact->account_id)
            ->where('remindable_type', $this->contact->getMorphClass())
            ->where('remindable_id', $this->contact->id)
            ->where('is_active', false)
            ->orderBy('id')
            ->get()
            ->map(fn (Reminder $reminder): array => [
                'uuid' => $reminder->uuid,
                'title' => $reminder->name,
                'detail' => $reminder->cadence->wording($reminder->frequency_interval),
                'reason' => $this->reason($reminder),
                'url' => route('reminders.show', ['vault' => $this->vault, 'reminder' => $reminder]),
                'reactivateUrl' => $reminder->inactive_reason === ReminderInactiveReasonEnum::ContactDeceased && ! $this->needsAnniversary($reminder)
                    ? route('contacts.reminders.activation.update', ['vault' => $this->vault, 'contact' => $this->contact, 'reminder' => $reminder])
                    : null,
            ])
            ->values()
            ->all());
    }

    private function needsAnniversary(Reminder $reminder): bool
    {
        return $this->contact->is_deceased && $this->contact->remembrance_reminder_id === $reminder->id
            && ! DeathDate::of($this->contact)->hasDayAndMonth();
    }

    private function reason(Reminder $reminder): string
    {
        if ($reminder->inactive_reason === ReminderInactiveReasonEnum::ContactDeceased && $this->needsAnniversary($reminder)) {
            return __('The anniversary reminder needs a day and month. Without them it will not recur.');
        }

        return match ($reminder->inactive_reason) {
            ReminderInactiveReasonEnum::ContactDeceased => __('Suspended when :name was marked as deceased.', ['name' => $this->contact->name]),
            ReminderInactiveReasonEnum::ValueCleared => __('Stopped because the date it read is gone.'),
            ReminderInactiveReasonEnum::RecordArchived => __('Stopped while the record is archived.'),
            ReminderInactiveReasonEnum::RecordDeleted => __('Stopped because the record was deleted.'),
            ReminderInactiveReasonEnum::FieldRemoved => __('Stopped because the field it reads has left the template.'),
            ReminderInactiveReasonEnum::CalendarNotSupported => __('Stopped because its date is now in a calendar that only comes back once a year.'),
            ReminderInactiveReasonEnum::TaskClosed, null => __('Stopped.'),
        };
    }
}
