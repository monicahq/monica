<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\ReminderCadenceEnum;
use App\Enums\ReminderInactiveReasonEnum;
use App\Helpers\DeathDate;
use App\Models\Contact;
use App\Models\Reminder;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Put the yearly reminder on the anniversary of a death on the day and month of that death, starting
 * it again if it was suspended, or suspend it when the date no longer gives a day and a month.
 */
class MoveRemembranceReminder
{
    public function __construct(
        private readonly User $user,
        private readonly Contact $contact,
        private readonly DeathDate $date,
        private readonly bool $reactivate = false,
    ) {}

    public function execute(): ?Reminder
    {
        $this->validate();

        $reminder = $this->contact->ownedRemembranceReminder();

        if (! $reminder instanceof Reminder) {
            return null;
        }

        if ($this->date->month === null || $this->date->day === null) {
            new DeactivateReminders(
                user: $this->user,
                subject: $reminder,
                reason: ReminderInactiveReasonEnum::ContactDeceased,
                writesToLog: false,
            )->execute();

            return $reminder->refresh();
        }

        $startsOn = self::anniversaryAnchor($this->date->month, $this->date->day, $reminder->timezone)->toDateString();

        $reminder = new UpdateReminder(
            user: $this->user,
            reminder: $reminder,
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: $reminder->time_of_day,
            startsOn: $startsOn,
            allowPastStart: true,
            includeRestOfToday: true,
        )->execute();

        if ($this->reactivate) {
            new ReactivateReminders(
                user: $this->user,
                subject: $reminder,
                reason: ReminderInactiveReasonEnum::ContactDeceased,
                writesToLog: false,
            )->execute();
        }

        return $reminder->refresh();
    }

    public static function anniversaryAnchor(int $month, int $day, string $timezone): CarbonImmutable
    {
        $today = CarbonImmutable::today($timezone);
        $year = $today->year;

        if ($month === 2 && $day === 29) {
            while (! checkdate($month, $day, $year)) {
                $year--;
            }

            return $today->setDate($year, $month, $day);
        }

        $anniversary = $today->setDate($year, $month, $day);

        return $anniversary->lessThan($today) ? $anniversary->addYear() : $anniversary;
    }

    private function validate(): void
    {
        if ($this->contact->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This contact is in another account.');
        }
    }
}
