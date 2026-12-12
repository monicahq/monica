<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\DatePrecisionEnum;
use App\Enums\DefaultFieldEnum;
use App\Enums\LifeEventCategoryEnum;
use App\Enums\LifeEventSourceEnum;
use App\Enums\ReminderCadenceEnum;
use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\ContactDeathIsNotValid;
use App\Helpers\DeathDate;
use App\Helpers\TextSanitizer;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use App\Models\Reminder;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

/**
 * Record that a contact has died, in one operation: the date as far as it is known, what happens to
 * each of their reminders, and optionally a life event and a yearly reminder on the anniversary.
 */
class MarkContactAsDeceased
{
    public const string KEEP = 'keep';

    public const string SUSPEND = 'suspend';

    private ?LifeEventType $lifeEventType = null;

    /** @var Collection<string, Reminder> */
    private Collection $activeReminders;

    /** @param  array<string, string>  $reminderChoices */
    public function __construct(
        private readonly User $user,
        private Contact $contact,
        private readonly DeathDate $date,
        private readonly array $reminderChoices = [],
        private readonly ?string $lifeEventTypeId = null,
        private ?string $newLifeEventTypeName = null,
        private readonly bool $remembrance = false,
        private readonly ?string $existingLifeEventId = null,
    ) {}

    public function execute(): Contact
    {
        $this->sanitize();
        DB::transaction(function (): void {
            $this->contact = Contact::query()->lockForUpdate()->findOrFail($this->contact->id);
            $this->validate();

            $this->mark();
            $this->suspendReminders();
            $this->recordLifeEvent();
            $this->remember();
        });

        $this->log();

        return $this->contact->refresh();
    }

    /** @return Collection<int, Reminder> */
    public static function activeRemindersOf(Contact $contact): Collection
    {
        return Reminder::query()
            ->where('account_id', $contact->account_id)
            ->where('remindable_type', $contact->getMorphClass())
            ->where('remindable_id', $contact->id)
            ->where('is_active', true)
            ->with('fieldValue')
            ->orderBy('id')
            ->get();
    }

    public static function suspendsByDefault(Reminder $reminder): bool
    {
        return $reminder->fieldValue?->field_key === DefaultFieldEnum::Birthday->value;
    }

    private function sanitize(): void
    {
        if ($this->newLifeEventTypeName !== null) {
            $this->newLifeEventTypeName = TextSanitizer::plainText($this->newLifeEventTypeName);
        }
    }

    private function validate(): void
    {
        if ($this->contact->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This contact is in another account.');
        }

        $this->user->authorize('markAsDeceased', $this->contact);

        $refusal = $this->date->refusal(
            birthday: $this->contact->birthday,
            today: CarbonImmutable::now($this->user->timezone)->startOfDay(),
        );

        if ($refusal !== null) {
            throw new ContactDeathIsNotValid($refusal, field: 'date');
        }

        foreach ($this->reminderChoices as $choice) {
            if (! in_array($choice, [self::KEEP, self::SUSPEND], true)) {
                throw new ContactDeathIsNotValid(__('Choose to keep or to suspend each reminder.'), field: 'reminders');
            }
        }

        $this->activeReminders = self::activeRemindersOf($this->contact)->keyBy('uuid');

        foreach (array_keys($this->reminderChoices) as $uuid) {
            if (! $this->activeReminders->has($uuid)) {
                throw new ModelNotFoundException('This reminder is not an active reminder of this contact.');
            }
        }

        $wantsALifeEvent = $this->lifeEventTypeId !== null || $this->newLifeEventTypeName !== null || $this->existingLifeEventId !== null;

        if ($wantsALifeEvent && ! $this->date->hasYear()) {
            throw new ContactDeathIsNotValid(__('A life event needs at least the year of death.'), field: 'life_event');
        }

        if ($this->existingLifeEventId !== null) {
            $this->contact->lifeEvents()
                ->where('life_events.vault_id', $this->contact->vault_id)
                ->where('life_events.uuid', $this->existingLifeEventId)
                ->firstOrFail();
        }

        if ($this->newLifeEventTypeName === '') {
            throw new ContactDeathIsNotValid(__('Give the new life event type a name.'), field: 'life_event');
        }

        if ($this->lifeEventTypeId !== null) {
            $this->lifeEventType = LifeEventType::query()
                ->where('account_id', $this->user->account_id)
                ->where('uuid', $this->lifeEventTypeId)
                ->firstOrFail();
        }

        if ($this->remembrance && ! $this->date->hasDayAndMonth()) {
            throw new ContactDeathIsNotValid(__('A yearly reminder needs the day and the month of death.'), field: 'remembrance');
        }
    }

    private function mark(): void
    {
        $this->contact->fill([
            'is_deceased' => true,
            ...$this->date->columns(),
        ])->save();
    }

    private function suspendReminders(): void
    {
        foreach ($this->activeReminders as $reminder) {
            $choice = $this->reminderChoices[$reminder->uuid]
                ?? (self::suspendsByDefault($reminder) ? self::SUSPEND : self::KEEP);

            if ($choice === self::KEEP) {
                continue;
            }

            new DeactivateReminders(
                user: $this->user,
                subject: $reminder,
                reason: ReminderInactiveReasonEnum::ContactDeceased,
                writesToLog: false,
            )->execute();
        }
    }

    private function recordLifeEvent(): void
    {
        if ($this->newLifeEventTypeName !== null) {
            $this->lifeEventType = new CreateLifeEventType(
                user: $this->user,
                lifeEventCategory: $this->category(),
                name: $this->newLifeEventTypeName,
                updatesLastInTouch: false,
            )->execute();
        }

        if ($this->lifeEventType === null) {
            return;
        }

        $date = $this->date->date();

        if ($date === null) {
            return;
        }

        new CreateLifeEvent(
            user: $this->user,
            vault: $this->contact->vault,
            contact: $this->contact,
            lifeEventType: $this->lifeEventType,
            happenedOn: $date,
            createdFrom: LifeEventSourceEnum::Contact,
            userWasThere: false,
            datePrecision: $this->date->precision() ?? DatePrecisionEnum::Day,
        )->execute();
    }

    private function remember(): void
    {
        if (! $this->remembrance || $this->date->month === null || $this->date->day === null) {
            return;
        }

        if ($this->contact->ownedRemembranceReminder() instanceof Reminder) {
            new MoveRemembranceReminder(user: $this->user, contact: $this->contact, date: $this->date, reactivate: true)->execute();

            return;
        }

        $reminder = new CreateManualReminder(
            user: $this->user,
            record: $this->contact,
            name: __('Anniversary of :name’s death', ['name' => $this->contact->name]),
            startsOn: MoveRemembranceReminder::anniversaryAnchor($this->date->month, $this->date->day, $this->user->timezone)->toDateString(),
            cadence: ReminderCadenceEnum::Yearly,
            timeOfDay: Reminder::DEFAULT_TIME,
            allowPastStart: true,
        )->execute();

        $this->contact->fill(['remembrance_reminder_id' => $reminder->id])->save();
    }

    private function category(): LifeEventCategory
    {
        return LifeEventCategory::query()
            ->where('account_id', $this->user->account_id)
            ->where('key', LifeEventCategoryEnum::RelationshipsAndFamily->value)
            ->first()
            ?? LifeEventCategory::query()
                ->where('account_id', $this->user->account_id)
                ->orderBy('position')
                ->firstOrFail();
    }

    private function log(): void
    {
        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::ContactMarkedAsDeceased,
            vault: $this->contact->vault,
            parameters: ['name' => $this->contact->name],
            loggable: $this->contact,
        );
    }
}
