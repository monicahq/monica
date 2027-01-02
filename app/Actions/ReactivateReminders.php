<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\ReminderOccurrenceCancelledReasonEnum;
use App\Enums\ReminderSourceEnum;
use App\Enums\UserActionEnum;
use App\Helpers\DeathDate;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Group;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Bring back the reminder rules one cause silenced, now that the cause has been reversed.
 */
class ReactivateReminders
{
    private int $count = 0;

    public function __construct(
        private readonly User $user,
        private readonly Contact|Entity|Field|Group|Reminder|Task $subject,
        private readonly ReminderInactiveReasonEnum $reason,
        private readonly bool $writesToLog = true,
    ) {}

    public function execute(): int
    {
        $this->validate();
        $this->reactivate();
        $this->log();

        return $this->count;
    }

    private function validate(): void
    {
        if ($this->subject->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This record is in another account.');
        }
    }

    private function reactivate(): void
    {
        DB::transaction(function (): void {
            $revived = $this->rules()->lockForUpdate()->get();

            if ($this->reason === ReminderInactiveReasonEnum::ContactDeceased) {
                $revived->load(['remindable', 'fieldValue']);
                $revived = $revived->reject(fn (Reminder $rule): bool => $this->keepSuspendedWhileBlocked($rule));
            }

            $revived->loadMissing('fieldValue');
            $revived = $revived->reject(fn (Reminder $rule): bool => $this->keepQuietInItsCalendar($rule));

            $this->count = $this->rules()->whereKey($revived->modelKeys())->update([
                'is_active' => true,
                'inactive_reason' => null,
                'deactivated_at' => null,
            ]);

            foreach ($revived as $rule) {
                if ($this->reason !== ReminderInactiveReasonEnum::ContactDeceased) {
                    new RestoreReminderOccurrences(
                        reminder: $rule,
                        reason: ReminderOccurrenceCancelledReasonEnum::forInactiveReason($this->reason),
                    )->execute();
                }

                $rule->refresh();
                $rule->schedule_revision++;
                $rule->schedule_changed_at = now();
                $rule->save();

                new GenerateReminderOccurrences(reminder: $rule)->execute();
            }
        });
    }

    /** A weekly or monthly rule stays quiet while its date is written in another calendar, saying so. */
    private function keepQuietInItsCalendar(Reminder $rule): bool
    {
        if ($rule->source !== ReminderSourceEnum::FieldValue || ! $rule->fieldValue instanceof FieldValue) {
            return false;
        }

        if ($rule->cadence->suits($rule->fieldValue->calendar_system)) {
            return false;
        }

        $rule->update(['inactive_reason' => ReminderInactiveReasonEnum::CalendarNotSupported]);

        return true;
    }

    private function keepSuspendedWhileBlocked(Reminder $rule): bool
    {
        $contact = $rule->remindable;

        if ($contact instanceof Contact && $contact->is_deceased && $contact->remembrance_reminder_id === $rule->id
            && ! DeathDate::of($contact)->hasDayAndMonth()) {
            return true;
        }

        $reason = match (true) {
            $rule->source === ReminderSourceEnum::FieldValue && $rule->fieldValue?->is_detached === true => ReminderInactiveReasonEnum::FieldRemoved,
            $rule->source === ReminderSourceEnum::FieldValue && $rule->fieldValue?->holdsADate() !== true => ReminderInactiveReasonEnum::ValueCleared,
            $contact instanceof Contact && $contact->is_archived => ReminderInactiveReasonEnum::RecordArchived,
            default => null,
        };

        if ($reason === null) {
            return false;
        }

        $rule->update(['inactive_reason' => $reason]);

        return true;
    }

    /** @return Builder<Reminder> */
    private function rules(): Builder
    {
        $query = Reminder::query()
            ->where('account_id', $this->user->account_id)
            ->where('is_active', false)
            ->where('inactive_reason', $this->reason);

        if ($this->subject instanceof Reminder) {
            return $query->whereKey($this->subject->id);
        }

        if ($this->subject instanceof Field) {
            return $query->where('field_id', $this->subject->id);
        }

        return $query
            ->where('remindable_type', $this->subject->getMorphClass())
            ->where('remindable_id', $this->subject->id);
    }

    private function log(): void
    {
        if (! $this->writesToLog) {
            return;
        }

        if ($this->count === 0) {
            return;
        }

        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::ReminderReactivation,
            vault: $this->subject instanceof Field ? null : $this->subject->vault,
            parameters: ['name' => $this->name(), 'count' => $this->count],
            loggable: $this->subject,
        );
    }

    private function name(): string
    {
        if ($this->subject instanceof Field) {
            return $this->subject->label;
        }

        if ($this->subject instanceof Reminder) {
            return $this->subject->remindable->name;
        }

        return $this->subject->name;
    }
}
