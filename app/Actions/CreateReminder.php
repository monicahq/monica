<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\ReminderCadenceEnum;
use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\ReminderSourceEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\ReminderIsNotValid;
use App\Exceptions\ValueAlreadyHasAReminder;
use App\Helpers\ReminderSchedule;
use App\Helpers\ReminderTime;
use App\Helpers\TextSanitizer;
use App\Helpers\TimezoneCatalogue;
use App\Jobs\LogUserAction;
use App\Models\FieldValue;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Ask to be reminded of a date somebody has written on a record.
 */
class CreateReminder
{
    private Reminder $reminder;

    private string $wording;

    public function __construct(
        private readonly User $user,
        private readonly FieldValue $fieldValue,
        private readonly ReminderCadenceEnum $cadence,
        private readonly string $timeOfDay,
        private readonly ?string $name = null,
        private readonly int $frequencyInterval = 1,
        private readonly ?string $timezone = null,
        private readonly ?ReminderInactiveReasonEnum $inactiveReason = null,
    ) {}

    public function execute(): Reminder
    {
        $this->sanitize();
        $this->validate();

        DB::transaction(function (): void {
            $this->refuseASecondRule();
            $this->create();
            $this->generate();
        });

        $this->log();

        return $this->reminder;
    }

    private function refuseASecondRule(): void
    {
        FieldValue::query()->whereKey($this->fieldValue->id)->lockForUpdate()->first();

        if ($this->fieldValue->reminder()->exists()) {
            throw new ValueAlreadyHasAReminder(__('There is already a reminder on this date.'));
        }
    }

    private function sanitize(): void
    {
        $given = TextSanitizer::nullablePlainText($this->name);

        $this->wording = $given ?? __(':label — :name', [
            'label' => $this->fieldValue->field->label,
            'name' => $this->fieldValue->valuable->name,
        ]);
    }

    private function validate(): void
    {
        if ($this->fieldValue->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This value is in another account.');
        }

        if ($this->fieldValue->valuable->is_archived === true) {
            throw new ReminderIsNotValid(__('This contact is archived, so a reminder about them would never be sent.'));
        }

        if (! $this->fieldValue->field->type->canDriveAReminder()) {
            throw new ReminderIsNotValid(__('This kind of field holds no date to be reminded of.'));
        }

        if (! $this->fieldValue->holdsADate() && $this->inactiveReason === null) {
            throw new ReminderIsNotValid(__('There is no date here to be reminded of.'));
        }

        if (! $this->fieldValue->calendar_system->isGregorian() && ! in_array($this->cadence, [ReminderCadenceEnum::Once, ReminderCadenceEnum::Yearly], true)) {
            throw new ReminderIsNotValid(__('Only once or yearly for a date in this calendar.'));
        }

        if ($this->frequencyInterval < 1 || $this->frequencyInterval > Reminder::MAXIMUM_INTERVAL) {
            throw new ReminderIsNotValid(__('A reminder cannot come back that many times over.'));
        }

        if (! ReminderTime::isATime($this->timeOfDay)) {
            throw new ReminderIsNotValid(__('This is not a time of day.'));
        }

        if (TimezoneCatalogue::find($this->zone()) === null) {
            throw new ReminderIsNotValid(__('This is not a time zone the application knows.'));
        }

        if ($this->inactiveReason === null && ! ReminderSchedule::hasADateLeft($this->candidate())) {
            throw new ReminderIsNotValid(__('This date has already passed, so a reminder sent once would never arrive.'));
        }
    }

    private function candidate(): Reminder
    {
        $rule = new Reminder;
        $rule->source = ReminderSourceEnum::FieldValue;
        $rule->cadence = $this->cadence;
        $rule->frequency_interval = $this->frequencyInterval;
        $rule->time_of_day = $this->timeOfDay;
        $rule->timezone = $this->zone();

        return $rule->setRelation('fieldValue', $this->fieldValue);
    }

    private function create(): void
    {
        $this->reminder = Reminder::query()->create([
            'account_id' => $this->fieldValue->account_id,
            'vault_id' => $this->fieldValue->vault_id,
            'remindable_type' => $this->fieldValue->valuable_type,
            'remindable_id' => $this->fieldValue->valuable_id,
            'field_id' => $this->fieldValue->field_id,
            'field_value_id' => $this->fieldValue->id,
            'name' => $this->wording,
            'source' => ReminderSourceEnum::FieldValue,
            'cadence' => $this->cadence,
            'frequency_interval' => $this->cadence->recurs() ? $this->frequencyInterval : 1,
            'time_of_day' => $this->timeOfDay,
            'timezone' => $this->zone(),
            'is_active' => $this->inactiveReason === null,
            'inactive_reason' => $this->inactiveReason,
            'deactivated_at' => $this->inactiveReason === null ? null : now(),
            'created_by_user_id' => $this->user->id,
        ]);
    }

    private function generate(): void
    {
        new GenerateReminderOccurrences(reminder: $this->reminder)->execute();
    }

    private function zone(): string
    {
        return $this->timezone ?? $this->user->timezone;
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::ReminderCreation,
            vault: $this->fieldValue->vault,
            parameters: ['label' => $this->fieldValue->field->label, 'name' => $this->fieldValue->valuable->name],
            loggable: $this->reminder,
        );
    }
}
