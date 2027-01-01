<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\ReminderCadenceEnum;
use App\Enums\ReminderOccurrenceCancelledReasonEnum;
use App\Enums\ReminderSourceEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\ReminderIsNotValid;
use App\Helpers\ReminderSchedule;
use App\Helpers\ReminderTime;
use App\Helpers\TextSanitizer;
use App\Helpers\TimezoneCatalogue;
use App\Jobs\LogUserAction;
use App\Models\FieldValue;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Change what a reminder says and when it fires, and, for a reminder somebody wrote about a contact,
 * the date it starts from. About a task, it also changes who receives it. Answers already given are
 * never touched.
 */
class UpdateReminder
{
    use WritesReminderRecipients;

    private string $wording;

    /** @param  list<int|string>|null  $recipients  ids of the people, only read on a reminder about a task */
    public function __construct(
        private readonly User $user,
        private readonly Reminder $reminder,
        private readonly ReminderCadenceEnum $cadence,
        private readonly string $timeOfDay,
        private readonly ?string $name = null,
        private readonly int $frequencyInterval = 1,
        private readonly ?string $timezone = null,
        private readonly ?string $startsOn = null,
        private readonly bool $allowPastStart = false,
        private readonly bool $includeRestOfToday = false,
        private readonly ?array $recipients = null,
        private readonly ?bool $notifiesAssignees = null,
    ) {}

    public function execute(): Reminder
    {
        $this->sanitize();
        $this->validate();

        $moved = $this->scheduleIsMoving();
        $renamed = $this->wording !== $this->reminder->name;

        $readdressed = DB::transaction(function () use ($moved): bool {
            if ($moved) {
                $this->cancelWhatIsAhead();
            }

            $this->update();

            if ($moved) {
                $this->rebuildTheDeadlines();
            }

            return $this->readdress();
        });

        if ($moved || $renamed || $readdressed) {
            $this->log();
        }

        return $this->reminder;
    }

    private function readdress(): bool
    {
        $task = $this->reminder->remindable;

        if (! $task instanceof Task || ($this->recipients === null && $this->notifiesAssignees === null)) {
            return false;
        }

        $people = $this->checkedRecipients(
            vault: $task->vault,
            recipients: $this->recipients ?? $this->reminder->recipients()->pluck('users.id')->all(),
            notifiesAssignees: $this->notifiesAssignees ?? $this->reminder->notifies_assignees,
        );

        $this->reminder->notifies_assignees = $this->notifiesAssignees ?? $this->reminder->notifies_assignees;
        $hasSwitched = $this->reminder->isDirty('notifies_assignees');
        $this->reminder->save();

        return $this->nameRecipients($this->reminder, $people) || $hasSwitched;
    }

    private function scheduleIsMoving(): bool
    {
        return $this->reminder->cadence !== $this->cadence
            || $this->reminder->frequency_interval !== $this->intervalToStore()
            || ($this->startsOn !== null && $this->startsOn !== $this->reminder->starts_on?->format('Y-m-d'))
            || mb_substr($this->reminder->time_of_day, 0, 5) !== mb_substr($this->timeOfDay, 0, 5)
            || ($this->timezone !== null && $this->timezone !== $this->reminder->timezone);
    }

    private function candidate(): Reminder
    {
        $rule = $this->reminder->replicate();
        $rule->cadence = $this->cadence;
        $rule->frequency_interval = $this->intervalToStore();
        $rule->time_of_day = $this->timeOfDay;
        $rule->timezone = $this->timezone ?? $this->reminder->timezone;
        $rule->starts_on = $this->startsOn ?? $this->reminder->starts_on;
        $rule->schedule_changed_at = null;

        return $rule->setRelation('fieldValue', $this->reminder->fieldValue);
    }

    private function intervalToStore(): int
    {
        return $this->cadence->recurs() ? $this->frequencyInterval : 1;
    }

    private function cancelWhatIsAhead(): void
    {
        new CancelReminderOccurrences(
            reminder: $this->reminder,
            reason: ReminderOccurrenceCancelledReasonEnum::RuleChanged,
            includePast: false,
            includeRestOfToday: $this->includeRestOfToday,
        )->execute();
    }

    private function rebuildTheDeadlines(): void
    {
        $this->reminder->schedule_revision++;
        $this->reminder->schedule_changed_at = now();
        $this->reminder->save();

        new GenerateReminderOccurrences(reminder: $this->reminder->refresh())->execute();
    }

    private function sanitize(): void
    {
        $given = TextSanitizer::nullablePlainText($this->name);

        $this->wording = $given ?? ($this->reminder->field === null
            ? $this->reminder->name
            : __(':label — :name', [
                'label' => $this->reminder->field->label,
                'name' => $this->reminder->remindable?->name,
            ]));
    }

    private function validate(): void
    {
        if ($this->reminder->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This reminder is in another account.');
        }

        if ($this->startsOn !== null && $this->reminder->source !== ReminderSourceEnum::Manual) {
            throw new ReminderIsNotValid(__('This reminder reads its date from the contact.'), field: 'starts_on');
        }

        if ($this->startsOn !== null && CarbonImmutable::hasFormat($this->startsOn, 'Y-m-d') === false) {
            throw new ReminderIsNotValid(__('This is not a date.'), field: 'starts_on');
        }

        if ($this->reminder->fieldValue instanceof FieldValue && ! $this->cadence->suits($this->reminder->fieldValue->calendar_system)) {
            throw new ReminderIsNotValid(__('Only once or yearly for a date in this calendar.'), field: 'cadence');
        }

        if ($this->frequencyInterval < 1 || $this->frequencyInterval > Reminder::MAXIMUM_INTERVAL) {
            throw new ReminderIsNotValid(__('A reminder cannot come back that many times over.'), field: 'interval');
        }

        if (! ReminderTime::isATime($this->timeOfDay)) {
            throw new ReminderIsNotValid(__('This is not a time of day.'), field: 'time');
        }

        if ($this->timezone !== null && TimezoneCatalogue::find($this->timezone) === null) {
            throw new ReminderIsNotValid(__('This is not a time zone the application knows.'), field: 'timezone');
        }

        $today = CarbonImmutable::now($this->timezone ?? $this->reminder->timezone)->toDateString();

        if (! $this->allowPastStart && $this->startsOn !== null && $this->startsOn !== $this->reminder->starts_on?->format('Y-m-d') && $this->startsOn < $today) {
            throw new ReminderIsNotValid(__('A reminder cannot start in the past.'), field: 'starts_on');
        }

        if ($this->scheduleIsMoving() && ! ReminderSchedule::hasADateLeft($this->candidate())) {
            throw new ReminderIsNotValid(
                __('This date has already passed, so a reminder sent once would never arrive.'),
                field: $this->reminder->source === ReminderSourceEnum::Manual ? 'starts_on' : 'cadence',
            );
        }
    }

    private function update(): void
    {
        $this->reminder->name = $this->wording;
        $this->reminder->cadence = $this->cadence;
        $this->reminder->frequency_interval = $this->intervalToStore();
        $this->reminder->starts_on = $this->startsOn ?? $this->reminder->starts_on;
        $this->reminder->time_of_day = $this->timeOfDay;
        $this->reminder->timezone = $this->timezone ?? $this->reminder->timezone;
        $this->reminder->save();
    }

    private function log(): void
    {
        $isAboutATask = $this->reminder->remindable instanceof Task;

        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: $isAboutATask ? UserActionEnum::TaskReminderUpdate : UserActionEnum::ReminderUpdate,
            vault: $this->reminder->vault,
            parameters: $isAboutATask ? null : ['label' => $this->reminder->field->label ?? $this->reminder->name, 'name' => $this->reminder->remindable?->name],
            loggable: $this->reminder,
        );
    }
}
