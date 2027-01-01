<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\AccountImportOutcomeEnum;
use App\Enums\AccountImportReasonEnum;
use App\Enums\DatePrecisionEnum;
use App\Enums\FieldTypeEnum;
use App\Enums\LifeEventSourceEnum;
use App\Enums\ReminderCadenceEnum;
use App\Enums\ReminderOccurrenceCancelledReasonEnum;
use App\Enums\RhythmFrequencyEnum;
use App\Enums\ValueListEnum;
use App\Exceptions\NotEnoughStorageLeft;
use App\Exceptions\RelationshipIsAlreadyRecorded;
use App\Exceptions\RelationshipWouldLoopParentage;
use App\Exceptions\ValueListItemIsStopped;
use App\Helpers\KeepInTouchSchedule;
use App\Helpers\MonicaFourVocabulary;
use App\Models\AccountImportItem;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\File;
use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use App\Models\RelationshipCategory;
use App\Models\RelationshipType;
use App\Models\Reminder;
use App\Models\SectionVersion;
use App\Models\ValueListItem;
use Carbon\CarbonImmutable;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * How one item of a Monica 4 export is written, for the action writing an item of an import.
 */
trait WritesMonicaFourItems
{
    private const int NARRATIVE_LIMIT = 65535;

    private function writeAMonicaFourItem(): void
    {
        match ($this->item->kind) {
            'life_event_type' => $this->writeANature(),
            'relationship_type' => $this->writeARelationshipType(),
            'file' => $this->writeAFile(),
            'contact' => $this->writeAContact(),
            'reminder' => $this->writeAReminder(),
            'life_event' => $this->writeALifeEvent(),
            'call' => $this->writeACall(),
            'conversation' => $this->writeAConversation(),
            'pet' => $this->writeAPet(),
            'activity' => $this->writeAnActivity(),
            'relationship' => $this->writeARelationship(),
            'journal_entry' => $this->writeAJournalEntry(),
            'me' => null,
            'archive' => $this->archive(),
            'deceased' => $this->markAsDeceased(),
            default => $this->leaveOut(AccountImportReasonEnum::RefusedWhileWriting),
        };
    }

    private function writeANature(): void
    {
        $name = MonicaFourVocabulary::natureName((string) $this->payload('key'));

        $isAlreadyThere = LifeEventType::query()
            ->where('account_id', $this->user->account_id)
            ->where('name', $name)
            ->exists();

        if ($isAlreadyThere) {
            return;
        }

        $wanted = $this->payload('category');
        $category = LifeEventCategory::query()
            ->where('account_id', $this->user->account_id)
            ->where('key', MonicaFourVocabulary::natureCategory(is_string($wanted) ? $wanted : null)->value)
            ->firstOrFail();

        $this->record = new CreateLifeEventType(
            user: $this->user,
            lifeEventCategory: $category,
            name: $name,
        )->execute();
    }

    private function writeARelationshipType(): void
    {
        $relationship = (string) $this->payload('name');
        $name = MonicaFourVocabulary::roleName($relationship);

        $isAlreadyThere = RelationshipType::query()
            ->where('account_id', $this->user->account_id)
            ->where('name', $name)
            ->exists();

        if ($isAlreadyThere) {
            return;
        }

        $category = RelationshipCategory::query()
            ->where('account_id', $this->user->account_id)
            ->where('key', MonicaFourVocabulary::ownRelationshipCategory($relationship)->value)
            ->firstOrFail();

        $this->record = new CreateRelationshipType(
            user: $this->user,
            relationshipCategory: $category,
            name: $name,
            roleA: $name,
            roleB: MonicaFourVocabulary::roleName(MonicaFourVocabulary::reverseOf($relationship)),
            isSymmetric: ! MonicaFourVocabulary::isDirected($relationship),
        )->execute();
    }

    private function writeAContact(): void
    {
        $properties = (array) $this->payload('properties', []);

        if ($this->joinsMe($this->item->source_uuid)) {
            $me = $this->meOfTheVault();
            $this->writeIntoMe($me, fn () => $this->writeTheDetailsOf($me, $properties));

            return;
        }

        $contact = new CreateContact(
            user: $this->user,
            vault: $this->vault(),
            firstName: $this->shortText($properties['first_name'] ?? null),
            middleName: $this->shortText($properties['middle_name'] ?? null),
            lastName: $this->shortText($properties['last_name'] ?? null),
            nickname: $this->shortText($properties['nickname'] ?? null),
            isPartial: (bool) ($properties['is_partial'] ?? false),
            isFavourite: (bool) ($properties['is_starred'] ?? false),
        )->execute();

        $this->record = $contact;
        $this->writeTheDetailsOf($contact, $properties);
    }

    /** @param array<string, mixed> $properties */
    private function writeTheDetailsOf(Contact $contact, array $properties): void
    {
        $fields = $this->fieldsOf($contact);

        $this->updatingTheContactOnce($contact, function () use ($contact, $fields, $properties): void {
            $this->writeThePersonalDetails($contact, $fields, $properties);
            $this->writeTheWaysToReachThem($contact, $fields);
            $this->writeTheNotes($contact, $fields, $properties);
            $this->writeTheFiles($contact, $fields, $properties);
        });

        if ($this->valuesNotWritten > 0) {
            $this->reason = AccountImportReasonEnum::PartlyWritten;
        }
    }

    /**
     * @param  array<string, Field>  $fields
     * @param  array<string, mixed>  $properties
     */
    private function writeThePersonalDetails(Contact $contact, array $fields, array $properties): void
    {
        $contactCreatedAt = $this->payload('created_at');
        $contactUpdatedAt = $this->payload('updated_at');
        $createdAt = $this->dateOf($contactCreatedAt);
        $updatedAt = $this->dateOf($contactUpdatedAt) ?? $createdAt;
        $gender = $properties['gender'] ?? null;

        if (is_string($gender)) {
            $type = $this->reference('genders')[$gender] ?? null;
            $wanted = MonicaFourVocabulary::gender(is_string($type) ? $type : null);
            $item = $this->itemOf($fields['/gender'] ?? null, $wanted->value);

            if ($item === null || ! $this->setValue($contact, $fields, '/gender', valueListItem: $item, createdAt: $createdAt, updatedAt: $updatedAt)) {
                $this->addANote($contact, $fields, __(':label: :value', ['label' => __('Gender'), 'value' => __($wanted->label())]), $contactCreatedAt, $contactUpdatedAt);
            }
        }

        $birthdate = $properties['birthdate'] ?? null;

        $date = is_array($birthdate) && is_string($birthdate['date'] ?? null) ? $this->dateOf($birthdate['date']) : null;

        if ($date instanceof CarbonImmutable) {
            $isAgeBased = (bool) ($birthdate['is_age_based'] ?? false);
            $yearIsUnknown = (bool) ($birthdate['is_year_unknown'] ?? false);

            if ($isAgeBased) {
                $this->addANote($contact, $fields, __('Born around :year', ['year' => $date->year]), $contactCreatedAt, $contactUpdatedAt);
            }

            if (! $isAgeBased && ! $this->setValue($contact, $fields, '/birthday', value: $date->format('Y-m-d'), yearIsUnknown: $yearIsUnknown, createdAt: $createdAt, updatedAt: $updatedAt)) {
                $this->addANote($contact, $fields, __(':label: :value', ['label' => __('Birthday'), 'value' => $date->format($yearIsUnknown ? 'm-d' : 'Y-m-d')]), $contactCreatedAt, $contactUpdatedAt);
            }
        }

        $description = $this->text($properties['description'] ?? null);

        if ($description !== null && ! $this->setValue($contact, $fields, '/description', value: $description, createdAt: $createdAt, updatedAt: $updatedAt)) {
            $this->addANote($contact, $fields, __(':label: :value', ['label' => __('Description'), 'value' => $description]), $contactCreatedAt, $contactUpdatedAt);
        }
    }

    /** @param array<string, Field> $fields */
    private function writeTheWaysToReachThem(Contact $contact, array $fields): void
    {
        $hasAWebsite = false;

        foreach ((array) $this->payload('contact_fields', []) as $contactField) {
            if (! is_array($contactField)) {
                continue;
            }

            $type = $contactField['type'] ?? null;
            $kind = is_string($type) ? (array) ($this->reference('contact_field_types')[$type] ?? []) : [];
            $data = $this->text($contactField['data'] ?? null);

            if ($data === null) {
                continue;
            }

            $isWritten = match ($kind['type'] ?? null) {
                'email' => $this->setValue($contact, $fields, 'emails/email', value: preg_replace('/^mailto:/i', '', $data), createdAt: $this->dateOf($contactField['created_at'] ?? null), updatedAt: $this->dateOf($contactField['updated_at'] ?? null)),
                'phone' => $this->setValue($contact, $fields, 'phones/phone', value: preg_replace('/^tel:/i', '', $data), createdAt: $this->dateOf($contactField['created_at'] ?? null), updatedAt: $this->dateOf($contactField['updated_at'] ?? null)),
                default => ! $hasAWebsite
                    && preg_match('#^https?://#i', $data) === 1
                    && ($hasAWebsite = $this->setValue($contact, $fields, '/website', value: $data, createdAt: $this->dateOf($contactField['created_at'] ?? null), updatedAt: $this->dateOf($contactField['updated_at'] ?? null))),
            };

            if (! $isWritten) {
                $isWritten = $this->addANote($contact, $fields, __(':label: :value', ['label' => $kind['name'] ?? __('Contact information'), 'value' => $data]), $contactField['created_at'] ?? null, $contactField['updated_at'] ?? null);
            }

            if ($isWritten) {
                $this->countWritten('contact_fields');
            }
        }

        foreach ((array) $this->payload('addresses', []) as $address) {
            $wording = $this->shortText($address['name'] ?? null);
            $parts = [
                'po_box' => '',
                'extended' => '',
                'street' => (string) ($address['street'] ?? ''),
                'city' => (string) ($address['city'] ?? ''),
                'region' => (string) ($address['province'] ?? ''),
                'postal_code' => (string) ($address['postal_code'] ?? ''),
                'country' => (string) ($address['country'] ?? ''),
            ];

            $isWritten = $this->setValue(
                $contact,
                $fields,
                'addresses/address',
                value: $parts,
                valueListItem: $wording === null ? null : $this->itemOf($fields['addresses/address'] ?? null, ValueListItem::OPEN_KEY),
                labelWording: $wording,
                createdAt: $this->dateOf($address['created_at'] ?? null),
                updatedAt: $this->dateOf($address['updated_at'] ?? null),
            );

            if (! $isWritten) {
                $isWritten = $this->addANote($contact, $fields, implode(', ', array_filter($parts)), $address['created_at'] ?? null, $address['updated_at'] ?? null);
            }

            if ($isWritten) {
                $this->countWritten('addresses');
            }
        }
    }

    /**
     * @param  array<string, Field>  $fields
     * @param  array<string, mixed>  $properties
     */
    private function writeTheNotes(Contact $contact, array $fields, array $properties): void
    {
        foreach ((array) $this->payload('notes', []) as $note) {
            $body = $this->text($note['body'] ?? null, keepAsWritten: true);

            if ($body !== null && $this->addANote($contact, $fields, $body, $note['created_at'] ?? null, $note['updated_at'] ?? null, keepAsWritten: true)) {
                $this->countWritten('notes');
            }
        }

        $tags = is_array($properties['tags'] ?? null) ? $properties['tags'] : [];
        $labelled = [
            [__('Job'), $properties['job'] ?? null],
            [__('Company'), $properties['company'] ?? null],
            [__('Food preferences'), $properties['food_preferences'] ?? null],
        ];

        foreach ($labelled as [$label, $value]) {
            $value = $this->text($value);

            if ($value !== null) {
                $this->addANote($contact, $fields, __(':label: :value', ['label' => $label, 'value' => $value]), $this->payload('created_at'));
            }
        }

        $leftOver = $this->writeTheTags($contact, $fields, $tags);
        $tagList = $this->text(implode(', ', $leftOver));

        if ($tagList !== null && $this->addANote($contact, $fields, __(':label: :value', ['label' => __('Tags'), 'value' => $tagList]), $this->payload('created_at'))) {
            $this->countWritten('tags', count($leftOver));
        }

        foreach ((array) $this->payload('gifts', []) as $gift) {
            $isWritten = $this->addANote($contact, $fields, __(':label: :value', ['label' => __('Gift'), 'value' => $this->sentence([
                $gift['name'] ?? null,
                $gift['comment'] ?? null,
                $gift['url'] ?? null,
                $gift['amount'] ?? null,
                match ($gift['status'] ?? null) {
                    'idea' => __('An idea'),
                    'offered' => __('Offered'),
                    'received' => __('Received'),
                    default => null,
                },
                $this->labelled(__('Date'), $this->dateOf($gift['date'] ?? null)?->format('Y-m-d')),
            ])]), $gift['created_at'] ?? null, $gift['updated_at'] ?? null);

            if ($isWritten) {
                $this->countWritten('gifts');
            }
        }

        foreach ((array) $this->payload('debts', []) as $debt) {
            $amount = trim(($debt['amount'] ?? '').' '.($debt['currency']['iso'] ?? ''));

            $isWritten = $this->addANote($contact, $fields, __(':label: :value', ['label' => __('Debt'), 'value' => $this->sentence([
                ($debt['in_debt'] ?? false) ? __('You owe :amount', ['amount' => $amount]) : __('Owes you :amount', ['amount' => $amount]),
                ($debt['status'] ?? null) === 'complete' ? __('Settled') : null,
            ])]), $debt['created_at'] ?? null, $debt['updated_at'] ?? null);

            if ($isWritten) {
                $this->countWritten('debts');
            }
        }

        foreach ((array) $this->payload('tasks', []) as $task) {
            $completed = (bool) ($task['completed'] ?? false);

            $isWritten = $this->addANote($contact, $fields, __(':label: :value', ['label' => __('Task'), 'value' => $this->sentence([
                $task['title'] ?? null,
                $task['description'] ?? null,
                $completed ? __('Done') : null,
                $completed ? $this->labelled(__('Completed'), $this->dateOf($task['completed_at'] ?? null)?->setTimezone($this->user->timezone)->format('Y-m-d')) : null,
            ])]), $task['created_at'] ?? null, $task['updated_at'] ?? null);

            if ($isWritten) {
                $this->countWritten('tasks');
            }
        }
    }

    /**
     * @param  array<string, Field>  $fields
     * @param  array<string, mixed>  $properties
     */
    private function writeTheFiles(Contact $contact, array $fields, array $properties): void
    {
        foreach ([['photos', 'photo/image'], ['documents', 'document/file']] as [$list, $path]) {
            foreach ((array) $this->payload($list, []) as $uuid) {
                $file = $this->fileOf((string) $uuid);

                if ($file instanceof File && ! $this->setValue($contact, $fields, $path, file: $file)) {
                    $this->leaveOutTheFile((string) $uuid, AccountImportReasonEnum::FileTypeNotKept);
                }
            }
        }

        $this->putTheAvatar($contact, $this->fileOf($properties['avatar_photo'] ?? null));
    }

    private function writeAReminder(): void
    {
        $contact = $this->contactOf($this->payload('contact'));

        if (! $contact instanceof Contact) {
            $this->leaveOut(AccountImportReasonEnum::ContactNotInTheFile);

            return;
        }

        $days = (int) $this->payload('stay_in_touch_days', 0);

        if ($days > 0) {
            $this->writeTheStayInTouchRhythm($contact, $days);

            return;
        }

        $reminder = (array) $this->payload('reminder', []);

        $initial = CarbonImmutable::parse((string) ($reminder['initial_date'] ?? 'now'))->startOfDay();
        $interval = max(1, min(Reminder::MAXIMUM_INTERVAL, (int) ($reminder['frequency_number'] ?? 1)));
        $cadence = match ($reminder['frequency_type'] ?? null) {
            'week' => ReminderCadenceEnum::Weekly,
            'month' => ReminderCadenceEnum::Monthly,
            'year' => ReminderCadenceEnum::Yearly,
            default => ReminderCadenceEnum::Once,
        };

        if ($cadence === ReminderCadenceEnum::Once && $this->theReminderIsPast($initial)) {
            $this->keepThePastReminderAsANote($contact, $reminder, $initial);

            return;
        }

        $birthday = $this->birthdayOf($contact, $reminder);

        if ($birthday instanceof FieldValue && $birthday->reminder()->exists()) {
            $this->leaveOut(AccountImportReasonEnum::BirthdayAlreadyHasAReminder);

            return;
        }

        if ($birthday instanceof FieldValue) {
            $rule = new CreateReminder(
                user: $this->user,
                fieldValue: $birthday,
                cadence: ReminderCadenceEnum::Yearly,
                timeOfDay: Reminder::DEFAULT_TIME,
                name: $this->shortText($reminder['title'] ?? null),
            )->execute();
        } else {
            $rule = new CreateManualReminder(
                user: $this->user,
                record: $contact,
                name: $this->shortText($reminder['title'] ?? null) ?? __('Reminder'),
                startsOn: $initial->format('Y-m-d'),
                cadence: $cadence,
                timeOfDay: Reminder::DEFAULT_TIME,
                frequencyInterval: $interval,
                allowPastStart: $cadence->recurs(),
            )->execute();
        }

        $this->record = $rule;
        $this->keepTheDescriptionAsANote($contact, $reminder, $initial);

        if (! (bool) ($reminder['inactive'] ?? false)) {
            return;
        }

        Reminder::query()->whereKey($rule->id)->update([
            'is_active' => false,
            'inactive_reason' => null,
            'deactivated_at' => now(),
        ]);

        new CancelReminderOccurrences(
            reminder: $rule,
            reason: ReminderOccurrenceCancelledReasonEnum::RuleChanged,
            includePast: true,
        )->execute();
    }

    /**
     * Stay in touch is Keep in touch now: the same number of days, due when Monica 4 would have
     * reminded. Keep in touch counts from Last in touch, or from the day it started when there is
     * none, so the rhythm starts one rhythm before the trigger date, and a date both would miss is
     * snoozed to.
     */
    private function writeTheStayInTouchRhythm(Contact $contact, int $days): void
    {
        if ($this->user->inspect('keepInTouch', $contact)->denied()) {
            $this->leaveOut(AccountImportReasonEnum::KeepInTouchNotPossible);

            return;
        }

        // Monica keeps at most ten years between two suggestions; a longer stay in touch is that.
        $days = min($days, RhythmFrequencyEnum::MAXIMUM_DAYS);

        // The same interval as Every week and Every two weeks, so the contact lands in their column on the board.
        $frequency = match ($days) {
            7 => RhythmFrequencyEnum::Weekly,
            14 => RhythmFrequencyEnum::Fortnightly,
            default => RhythmFrequencyEnum::Days,
        };

        $triggerDate = $this->stayInTouchTriggerDate();
        $rhythm = new CreateContactRhythm(user: $this->user, contact: $contact, frequency: $frequency, days: $days)->execute();

        if ($triggerDate instanceof CarbonImmutable) {
            $rhythm->started_on = $triggerDate->subDays($days);
            $rhythm->save();
        }

        $this->record = $rhythm;

        if (! $triggerDate instanceof CarbonImmutable) {
            return;
        }

        // Last in touch, set by an imported call or activity, moves the next date on its own, and a
        // snooze puts the date Monica 4 would have reminded back. Only it can be shown: a snooze is
        // read once it is past today and past what Keep in touch would have said anyway, and one to
        // a day already gone is refused. Without it the date reads as overdue unless Last in touch
        // has already moved the next date past today.
        $triggerDay = $triggerDate->toDateString();
        $next = KeepInTouchSchedule::for(rhythm: $rhythm, user: $this->user)->nextOn();

        if ($triggerDay > $next->toDateString() && $triggerDay > CarbonImmutable::now($this->user->timezone)->toDateString()) {
            new SnoozeContactRhythm(user: $this->user, contact: $contact, until: $triggerDay)->execute();
        }
    }

    /**
     * The day Monica 4 would have reminded. It compared the trigger date with the user's today on
     * the trigger's own calendar day, as Carbon's isSameDay reads both without converting, so that
     * is its UTC date. Days here are UTC midnight, as KeepInTouchSchedule reads them.
     */
    private function stayInTouchTriggerDate(): ?CarbonImmutable
    {
        $triggerDate = $this->dateOf($this->payload('stay_in_touch_trigger_date'));

        return $triggerDate === null ? null : CarbonImmutable::parse($triggerDate->utc()->toDateString(), 'UTC');
    }

    private function writeALifeEvent(): void
    {
        $contact = $this->contactOf($this->payload('contact'));

        if (! $contact instanceof Contact) {
            $this->leaveOut(AccountImportReasonEnum::ContactNotInTheFile);

            return;
        }

        $own = $this->payload('nature');
        $key = is_string($own) ? $own : (string) ($this->reference('life_event_types')[$this->payload('type')]['key'] ?? '');
        $shipped = MonicaFourVocabulary::nature($key);
        $nature = $shipped === null ? $this->ownNatureCalled(MonicaFourVocabulary::natureName($key)) : $this->natureKeyed($shipped->value);
        $participant = $this->contactOf($this->payload('participant'));
        $happenedOn = $this->dateOf($this->payload('happened_at'));

        if (! $happenedOn instanceof CarbonImmutable) {
            $this->leaveOut(AccountImportReasonEnum::DateNotValid);

            return;
        }

        $lifeEvent = new CreateLifeEvent(
            user: $this->user,
            vault: $this->vault(),
            contact: $contact,
            lifeEventType: $nature,
            happenedOn: $happenedOn,
            title: $this->shortText($this->payload('name')),
            narrative: $this->withinTheNarrativeLimit($this->text($this->payload('note'))),
            participants: ! $contact->is_me && $participant instanceof Contact && $participant->isNot($contact) ? [$participant] : [],
            createdFrom: LifeEventSourceEnum::Import,
            // A life event, a death or a first meeting is news or a milestone, not a moment you shared that day.
            // On Me it stays unsaid: being you there is always true, and saying otherwise is refused.
            userWasThere: $contact->is_me ? null : false,
        )->execute();

        $precision = DatePrecisionEnum::tryFrom((string) $this->payload('date_precision'));

        if ($precision instanceof DatePrecisionEnum) {
            $lifeEvent->forceFill(['date_precision' => $precision])->saveQuietly();
        }

        $this->record = $lifeEvent;
    }

    private function writeACall(): void
    {
        $called = $this->payload('contact_called');
        $direction = is_bool($called) ? ($called ? 'Incoming' : 'Outgoing') : null;
        $values = $direction === null ? [] : $this->choiceInANature('call', 'direction', $direction);
        $emotions = implode(', ', array_filter(array_map($this->text(...), (array) $this->payload('emotions', []))));

        $this->writeOneOf('call', $this->payload('called_at'), null, $this->lines([
            $this->text($this->payload('content')),
            $direction !== null && $values === [] ? $this->labelled(__('Direction'), __($direction)) : null,
            $emotions === '' ? null : $this->labelled(__('Emotions'), $emotions),
        ]), $values);
    }

    /** @return array<int, int> */
    private function choiceInANature(string $nature, string $fieldKey, string $choice): array
    {
        $field = LifeEventType::query()
            ->where('account_id', $this->user->account_id)
            ->where('key', $nature)
            ->first()
            ?->structure?->publishedVersion
            ?->sectionVersions()
            ->with('fields.valueList.items')
            ->get()
            ->flatMap(fn (SectionVersion $section) => $section->fields)
            ->first(fn (Field $field): bool => $field->key === $fieldKey && in_array($field->type, [FieldTypeEnum::Select, FieldTypeEnum::Radio], true));

        // Editing the choices of a field renames them in place and leaves their keys, so only the label can be trusted.
        $item = $field?->valueList?->items
            ->first(fn (ValueListItem $item): bool => $item->is_active && in_array($item->label, [$choice, __($choice)], true));

        return $item instanceof ValueListItem ? [$field->id => $item->id] : [];
    }

    private function writeAConversation(): void
    {
        $contact = $this->contactOf($this->payload('contact'));
        $conversationDate = $this->dateOf($this->payload('happened_at'));
        $lines = array_map(
            function (array $message) use ($contact, $conversationDate): string {
                $writtenAt = $this->dateOf($message['written_at'] ?? null);
                $line = __(':label: :value', [
                    'label' => ($message['written_by_me'] ?? false) ? $this->user->name : $contact?->name,
                    'value' => $message['content'] ?? '',
                ]);

                if (! $writtenAt instanceof CarbonImmutable) {
                    return $line;
                }

                $sameDay = $conversationDate instanceof CarbonImmutable && $writtenAt->isSameDay($conversationDate);

                if ($sameDay && $writtenAt->isStartOfDay()) {
                    return $line;
                }

                $stamp = match (true) {
                    $sameDay => $writtenAt->format('H:i'),
                    $writtenAt->isStartOfDay() => $writtenAt->format('Y-m-d'),
                    default => $writtenAt->format('Y-m-d H:i'),
                };

                return "{$line} ({$stamp})";
            },
            array_filter((array) $this->payload('messages', []), is_array(...)),
        );

        $channelType = $this->payload('channel');
        $kind = is_string($channelType) ? ($this->reference('contact_field_types')[$channelType] ?? null) : null;
        $channel = $this->text(is_array($kind) ? ($kind['name'] ?? null) : null);

        $this->writeOneOf('message', $this->payload('happened_at'), null, $this->lines([
            $this->labelled(__('Channel'), $channel),
            implode("\n", $lines),
        ]));
    }

    private function writeAnActivity(): void
    {
        $participants = collect((array) $this->payload('participants', []))
            ->map(fn (mixed $uuid): ?Contact => $this->contactOf($uuid))
            ->filter()
            ->values();

        if ($participants->isEmpty()) {
            $this->leaveOut(AccountImportReasonEnum::ContactNotInTheFile);

            return;
        }

        $happenedOn = $this->dateOf($this->payload('happened_at'));

        if (! $happenedOn instanceof CarbonImmutable) {
            $this->leaveOut(AccountImportReasonEnum::DateNotValid);

            return;
        }

        $typeUuid = $this->payload('type');
        $type = is_string($typeUuid) ? ($this->reference('activity_types')[$typeUuid] ?? null) : null;
        $categoryUuid = is_array($type) ? ($type['category'] ?? null) : null;
        $category = is_string($categoryUuid) ? ($this->reference('activity_type_categories')[$categoryUuid] ?? null) : null;

        $this->record = new CreateLifeEvent(
            user: $this->user,
            vault: $this->vault(),
            contact: $participants->first(),
            lifeEventType: $this->natureKeyed('time_together'),
            happenedOn: $happenedOn,
            title: $this->shortText($this->payload('summary')),
            narrative: $this->withinTheNarrativeLimit($this->lines([
                $this->text($this->payload('description')),
                $this->labelled(__('Type'), $this->text(is_array($type) ? ($type['name'] ?? null) : null)),
                $this->labelled(__('Category'), $this->text($category)),
            ])),
            participants: $participants->slice(1)->values()->all(),
            createdFrom: LifeEventSourceEnum::Import,
            userWasThere: true,
        )->execute();
    }

    /** @param  array<int, int>  $values */
    private function writeOneOf(string $nature, mixed $happenedAt, ?string $title, ?string $narrative, array $values = []): void
    {
        $contact = $this->contactOf($this->payload('contact'));

        if (! $contact instanceof Contact) {
            $this->leaveOut(AccountImportReasonEnum::ContactNotInTheFile);

            return;
        }

        $happenedOn = $this->dateOf($happenedAt);

        if (! $happenedOn instanceof CarbonImmutable) {
            $this->leaveOut(AccountImportReasonEnum::DateNotValid);

            return;
        }

        $this->record = new CreateLifeEvent(
            user: $this->user,
            vault: $this->vault(),
            contact: $contact,
            lifeEventType: $this->natureKeyed($nature),
            happenedOn: $happenedOn,
            title: $title,
            narrative: $this->withinTheNarrativeLimit($narrative),
            values: $values,
            createdFrom: LifeEventSourceEnum::Import,
            userWasThere: true,
        )->execute();
    }

    private function writeAPet(): void
    {
        $contact = $this->contactOf($this->payload('contact'));

        if (! $contact instanceof Contact) {
            $this->leaveOut(AccountImportReasonEnum::ContactNotInTheFile);

            return;
        }

        $entityType = EntityType::query()
            ->where('account_id', $this->user->account_id)
            ->where('slug', 'animals')
            ->firstOrFail();

        $animal = new CreateEntity(
            user: $this->user,
            vault: $this->vault(),
            entityType: $entityType,
            name: $this->shortText($this->payload('name')) ?? __('Pet'),
        )->execute();

        $this->record = $animal;

        $fields = $this->fieldsOf($animal);
        $category = $this->payload('category');
        $species = MonicaFourVocabulary::species(is_string($category) ? $category : null);

        if ($species !== null) {
            $this->setValue($animal, $fields, '/species', value: $species);
        }

        $this->setValue($animal, $fields, 'caregivers/caregiver_person', relatedContact: $contact);
    }

    /**
     * Monica 4 shows a row on the page of `contact_is`, and its type says what `of_contact` is to
     * that person: a `parent` row means that `of_contact` is the parent.
     */
    private function writeARelationship(): void
    {
        $one = $this->contactOf($this->payload('of_contact'));
        $other = $this->contactOf($this->payload('contact_is'));

        if (! $one instanceof Contact || ! $other instanceof Contact) {
            $this->leaveOut(AccountImportReasonEnum::ContactNotInTheFile);

            return;
        }

        $name = (string) $this->payload('type');
        $shipped = MonicaFourVocabulary::relationshipType($name);
        $own = min($name, MonicaFourVocabulary::reverseOf($name));

        $type = RelationshipType::query()
            ->where('account_id', $this->user->account_id)
            ->when(
                $shipped !== null,
                fn ($query) => $query->where('key', $shipped[0]->value),
                fn ($query) => $query->where('name', MonicaFourVocabulary::roleName($own)),
            )
            ->firstOrFail();

        try {
            $this->record = new CreateRelationship(
                user: $this->user,
                vault: $this->vault(),
                contact: $one,
                relationshipType: $type,
                otherContact: $other,
                swapped: $shipped !== null ? $shipped[1] : MonicaFourVocabulary::isDirected($name) && $name !== $own,
            )->execute();
        } catch (RelationshipIsAlreadyRecorded) {
            $this->leaveOut(AccountImportReasonEnum::RelationshipAlreadyRecorded);
        } catch (RelationshipWouldLoopParentage) {
            $this->leaveOut(AccountImportReasonEnum::ParentageLoop);
        }
    }

    /**
     * A reminder for a single date already past is history: it is kept as a note on the contact,
     * dated the day it was due, rather than left out.
     *
     * @param  array<string, mixed>  $reminder
     */
    private function keepThePastReminderAsANote(Contact $contact, array $reminder, CarbonImmutable $initial): void
    {
        $written = $this->addANote($contact, $this->fieldsOf($contact), __(':label: :value', ['label' => __('Reminder'), 'value' => $this->sentence([
            $reminder['title'] ?? null,
            __('Due :date', ['date' => $initial->format('Y-m-d')]),
            $reminder['description'] ?? null,
        ])]), $initial);

        if (! $written) {
            $this->leaveOut(AccountImportReasonEnum::RefusedWhileWriting);

            return;
        }

        $this->record = $this->lastRow;
    }

    /**
     * A reminder in Monica only holds a name, so the description of its Monica 4 counterpart is
     * kept as a note beside it, kept in the payload for a rollback to remove.
     *
     * @param  array<string, mixed>  $reminder
     */
    private function keepTheDescriptionAsANote(Contact $contact, array $reminder, CarbonImmutable $initial): void
    {
        $description = $this->text($reminder['description'] ?? null);

        if ($description === null) {
            return;
        }

        $written = $this->addANote($contact, $this->fieldsOf($contact), __(':label: :value', ['label' => __('Reminder'), 'value' => $this->sentence([
            $reminder['title'] ?? null,
            $description,
        ])]), $this->dateOf($this->payload('created_at')) ?? $initial);

        if (! $written) {
            $this->reason = AccountImportReasonEnum::PartlyWritten;

            return;
        }

        // Only the row id: the rollback removes the row's values through field_value_row_id.
        if ($this->lastRow instanceof FieldValueRow) {
            $this->keptPayload = [
                ...($this->keptPayload ?? []),
                'rows' => [...($this->keptPayload['rows'] ?? []), $this->lastRow->id],
            ];
        }
    }

    /** A one-time reminder is past when its send time on its day has gone, as the reminder itself judges it. */
    private function theReminderIsPast(CarbonImmutable $initial): bool
    {
        $day = $initial->format('Y-m-d');
        $today = CarbonImmutable::now($this->user->timezone)->format('Y-m-d');

        if ($day !== $today) {
            return $day < $today;
        }

        return CarbonImmutable::parse($day.' '.Reminder::DEFAULT_TIME, $this->user->timezone)->utc()->lessThanOrEqualTo(now());
    }

    private function writeAJournalEntry(): void
    {
        $me = Contact::query()
            ->where('vault_id', $this->vault()->id)
            ->where('is_me', true)
            ->firstOrFail();

        $date = $this->dateOf($this->payload('date'));

        if (! $date instanceof CarbonImmutable) {
            $this->leaveOut(AccountImportReasonEnum::DateNotValid);

            return;
        }

        if ($this->payload('type') === 'day') {
            $rating = __('The day of :date was rated :rate out of 3.', ['date' => $date->format('Y-m-d'), 'rate' => (int) $this->payload('rate')]);

            $this->addANote($me, $this->fieldsOf($me), $this->sentence([$rating, $this->payload('comment')]), $date);
            $this->record = $this->lastRow;

            return;
        }

        $this->record = new CreateLifeEvent(
            user: $this->user,
            vault: $this->vault(),
            contact: $me,
            lifeEventType: $this->natureKeyed('reflection'),
            happenedOn: $date,
            title: $this->shortText($this->payload('title')),
            narrative: $this->withinTheNarrativeLimit($this->text($this->payload('post'))),
            createdFrom: LifeEventSourceEnum::Import,
        )->execute();
    }

    /** @param  array<string, Field>  $fields */
    private function setValue(
        Contact|Entity $record,
        array $fields,
        string $path,
        mixed $value = null,
        ?ValueListItem $valueListItem = null,
        ?string $labelWording = null,
        ?File $file = null,
        ?Contact $relatedContact = null,
        bool $yearIsUnknown = false,
        ?CarbonImmutable $createdAt = null,
        ?CarbonImmutable $updatedAt = null,
        bool $keepAsWritten = false,
    ): bool {
        $field = $fields[$path] ?? null;

        if (! $field instanceof Field) {
            return false;
        }

        if ($this->meAlreadyHolds($record, $field)) {
            return true;
        }

        try {
            DB::transaction(function () use ($record, $field, $value, $valueListItem, $labelWording, $file, $relatedContact, $yearIsUnknown, $createdAt, $updatedAt, $keepAsWritten): void {
                $this->lastRow = $field->parent_field_id === null
                    ? null
                    : new CreateFieldValueRow(user: $this->user, valuable: $record, field: $field->parent, writesToTheJournal: false)->execute();

                $written = new SetFieldValue(
                    user: $this->user,
                    valuable: $record,
                    field: $field,
                    row: $this->lastRow,
                    value: $value,
                    valueListItem: $valueListItem,
                    labelWording: $labelWording,
                    file: $file,
                    relatedContact: $relatedContact,
                    yearIsUnknown: $yearIsUnknown,
                    writesToTheJournal: false,
                    keepAsWritten: $keepAsWritten,
                )->execute();

                $dated = array_values(array_filter([$this->lastRow, $written->wasRecentlyCreated ? $written : null]));

                if (! $this->keepTheDates($dated, $createdAt, $updatedAt ?? $createdAt)) {
                    $this->keepTheDates($dated, $createdAt, $createdAt);
                }
            });
        } catch (NotEnoughStorageLeft $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            Log::warning('Left out a value an import could not write.', [
                'import' => $this->import->id,
                'item' => $this->item->id,
                'field' => $path,
                'exception' => $exception->getMessage(),
            ]);

            $this->lastRow = null;

            return false;
        }

        return true;
    }

    /** @param  list<FieldValueRow|FieldValue>  $records */
    private function keepTheDates(array $records, ?CarbonImmutable $createdAt, ?CarbonImmutable $updatedAt): bool
    {
        if (! $updatedAt instanceof CarbonImmutable) {
            return true;
        }

        // A database can refuse a date, such as an hour its time zone skipped. The value matters more than its date.
        try {
            DB::transaction(function () use ($records, $createdAt, $updatedAt): void {
                foreach ($records as $record) {
                    if ($createdAt instanceof CarbonImmutable) {
                        $record->setAttribute('created_at', $createdAt);
                    }

                    $record->setAttribute('updated_at', $updatedAt);
                    $record->saveQuietly();
                }
            });
        } catch (QueryException $exception) {
            Log::warning('Left out the dates of a value an import wrote.', [
                'import' => $this->import->id,
                'item' => $this->item->id,
                'exception' => $exception->getMessage(),
            ]);

            return false;
        }

        return true;
    }

    /**
     * @param  array<string, Field>  $fields
     * @param  array<int, mixed>  $tags
     * @return list<string>
     */
    private function writeTheTags(Contact $contact, array $fields, array $tags): array
    {
        $wordings = array_values(array_filter(array_map(fn (mixed $tag): ?string => $this->shortText($tag), $tags)));

        $field = collect($fields)->first(fn (Field $field): bool => $field->parent_field_id === null
            && $field->type === FieldTypeEnum::Multiselect
            && $field->valueList?->key === ValueListEnum::ContactCategories->value);

        if (! $field instanceof Field || $wordings === []) {
            return $wordings;
        }

        if ($this->meAlreadyHolds($contact, $field)) {
            return [];
        }

        $chosen = [];
        $leftOver = [];

        foreach ($wordings as $wording) {
            try {
                $item = new FindOrCreateValueListItem(user: $this->user, valueList: $field->valueList, wording: $wording)->execute();
            } catch (AuthorizationException|ValueListItemIsStopped) {
                $leftOver[] = $wording;

                continue;
            }

            if ($item->wasRecentlyCreated) {
                $this->keptPayload = [
                    ...($this->keptPayload ?? []),
                    'value_list_items' => [...($this->keptPayload['value_list_items'] ?? []), $item->id],
                ];
            }

            $chosen[$item->id] = $item;
        }

        if ($chosen !== []) {
            new SetFieldValue(
                user: $this->user,
                valuable: $contact,
                field: $field,
                valueListItems: collect($chosen)->sortBy('position')->values()->all(),
                writesToTheJournal: false,
            )->execute();

            $this->countWritten('tags', count($chosen));
        }

        return $leftOver;
    }

    /** @param array<string, Field> $fields */
    private function addANote(Contact $contact, array $fields, string $text, mixed $createdAt = null, mixed $updatedAt = null, bool $keepAsWritten = false): bool
    {
        if (! $this->setValue($contact, $fields, 'notes/note', value: $text, createdAt: $this->dateOf($createdAt), updatedAt: $this->dateOf($updatedAt), keepAsWritten: $keepAsWritten)) {
            $this->valuesNotWritten++;

            return false;
        }

        return true;
    }

    private function countWritten(string $kind, int $amount = 1): void
    {
        $this->written[$kind] = ($this->written[$kind] ?? 0) + $amount;
    }

    /** @return array<string, Field> */
    private function fieldsOf(Contact|Entity $record): array
    {
        $fields = $record->structureVersion
            ->sectionVersions()
            ->with('fields')
            ->get()
            ->flatMap(fn ($section) => $section->fields)
            ->keyBy('id');

        $byPath = [];

        foreach ($fields as $field) {
            $parent = $field->parent_field_id === null ? '' : ($fields[$field->parent_field_id]->key ?? '');
            $byPath[$parent.'/'.$field->key] = $field;
        }

        return $byPath;
    }

    /** @param  array<string, mixed>  $reminder */
    private function birthdayOf(Contact $contact, array $reminder): ?FieldValue
    {
        $birthdate = $this->payload('birthdate');

        if ((bool) ($reminder['delible'] ?? true) || ! is_string($birthdate)) {
            return null;
        }

        if (CarbonImmutable::parse($birthdate)->format('m-d') !== CarbonImmutable::parse((string) ($reminder['initial_date'] ?? ''))->format('m-d')) {
            return null;
        }

        return FieldValue::query()
            ->where('valuable_type', $contact->getMorphClass())
            ->where('valuable_id', $contact->id)
            ->where('field_key', 'birthday')
            ->first();
    }

    private function natureKeyed(string $key): LifeEventType
    {
        return LifeEventType::query()
            ->where('account_id', $this->user->account_id)
            ->where('key', $key)
            ->firstOrFail();
    }

    private function ownNatureCalled(string $name): LifeEventType
    {
        return LifeEventType::query()
            ->where('account_id', $this->user->account_id)
            ->whereNull('key')
            ->where('name', $name)
            ->firstOrFail();
    }

    private function dateOf(mixed $value): ?CarbonImmutable
    {
        if ($value instanceof CarbonImmutable) {
            return $value;
        }

        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            $date = CarbonImmutable::parse($value);
        } catch (InvalidFormatException) {
            return null;
        }

        if ($date->year < 1 || $date->year > 9999) {
            return null;
        }

        return $date;
    }

    /** @param list<mixed> $parts */
    private function sentence(array $parts): string
    {
        return implode('. ', array_filter(array_map($this->text(...), $parts)));
    }

    private function withinTheNarrativeLimit(?string $narrative): ?string
    {
        if ($narrative === null || strlen($narrative) <= self::NARRATIVE_LIMIT) {
            return $narrative;
        }

        $this->reason = AccountImportReasonEnum::PartlyWritten;

        return mb_strcut($narrative, 0, self::NARRATIVE_LIMIT, 'UTF-8');
    }

    /** @param list<?string> $lines */
    private function lines(array $lines): ?string
    {
        $kept = array_filter($lines, fn (?string $line): bool => $line !== null && $line !== '');

        return $kept === [] ? null : implode("\n", $kept);
    }

    private function labelled(string $label, ?string $value): ?string
    {
        return $value === null || $value === '' ? null : __(':label: :value', ['label' => $label, 'value' => $value]);
    }

    private function leaveOutTheFile(string $sourceUuid, AccountImportReasonEnum $reason): void
    {
        AccountImportItem::query()
            ->where('account_import_id', $this->import->id)
            ->where('kind', 'file')
            ->where('source_uuid', $sourceUuid)
            ->update(['outcome' => AccountImportOutcomeEnum::LeftOut->value, 'reason' => $reason->value]);
    }
}
