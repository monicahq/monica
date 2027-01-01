<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\AccountImportReasonEnum;
use App\Enums\CalendarSystemEnum;
use App\Enums\DatePrecisionEnum;
use App\Enums\LifeEventSourceEnum;
use App\Enums\RelationshipCategoryEnum;
use App\Enums\RelationshipStatusEnum;
use App\Enums\ReminderCadenceEnum;
use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\ReminderSourceEnum;
use App\Enums\RhythmFrequencyEnum;
use App\Enums\TaskLinkKindEnum;
use App\Enums\TaskRelationshipTypeEnum;
use App\Enums\TaskStatusEnum;
use App\Enums\UserActionEnum;
use App\Enums\VersionStatusEnum;
use App\Exceptions\ContactIsAlreadyInTheGroup;
use App\Exceptions\MembershipEndsBeforeItStarts;
use App\Exceptions\NotEnoughStorageLeft;
use App\Exceptions\RelationshipIsAlreadyRecorded;
use App\Exceptions\RelationshipWouldLoopParentage;
use App\Exceptions\ReminderIsNotValid;
use App\Exceptions\ValueListItemIsStopped;
use App\Helpers\CalendarDate;
use App\Helpers\StructureFileReader;
use App\Helpers\StructureWriter;
use App\Helpers\TextSanitizer;
use App\Jobs\LogUserAction;
use App\Models\AccountImportItem;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\File;
use App\Models\Group;
use App\Models\GroupFile;
use App\Models\LifeEvent;
use App\Models\LifeEventType;
use App\Models\RelationshipCategory;
use App\Models\RelationshipType;
use App\Models\Reminder;
use App\Models\StructureVersion;
use App\Models\StructureVersionPage;
use App\Models\StructureVersionSection;
use App\Models\Task;
use App\Models\TaskGeneration;
use App\Models\TaskLink;
use App\Models\ValueList;
use App\Models\ValueListItem;
use Carbon\CarbonImmutable;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * How one item of an export of this application is written, for the action writing an item of an import.
 */
trait WritesMonicaItems
{
    private function writeAMonicaItem(): void
    {
        match ($this->item->kind) {
            'vault' => $this->writeAVault(),
            'structure' => $this->writeATemplateVersion(),
            'life_event_type' => $this->writeAMonicaLifeEventType(),
            'relationship_type' => $this->writeAMonicaRelationshipType(),
            'file' => $this->writeAFile(),
            'contact' => $this->writeAMonicaContact(),
            'entity' => $this->writeAnEntity(),
            'life_event' => $this->writeAMonicaLifeEvent(),
            'related_values' => $this->writeTheRelatedValues(),
            'reminder' => $this->writeAMonicaReminder(),
            'relationship' => $this->writeAMonicaRelationship(),
            'group' => $this->writeAMonicaGroup(),
            'task' => $this->writeAMonicaTask(),
            'task_link' => $this->writeATaskLink(),
            'task_reminder' => $this->writeATaskReminder(),
            'task_relationship' => $this->writeATaskRelationship(),
            'me' => null,
            'archive' => $this->archive(),
            'deceased' => $this->markAsDeceased(),
            default => $this->leaveOut(AccountImportReasonEnum::RefusedWhileWriting),
        };
    }

    private function writeAVault(): void
    {
        if ($this->import->vault_id !== null) {
            $this->record = $this->vault();

            return;
        }

        $vault = new CreateVault(
            user: $this->user,
            name: (string) $this->shortText($this->payload('name')),
            description: $this->text($this->payload('description')),
            colour: $this->shortText($this->payload('colour')),
        )->execute();

        $this->import->created_vault_ids = [...$this->import->created_vault_ids, $vault->id];
        $this->import->save();

        $this->record = $vault;
    }

    private function writeATemplateVersion(): void
    {
        $raw = json_encode($this->payload('document'), JSON_THROW_ON_ERROR);
        $file = StructureFileReader::read($raw, expecting: 'template');
        $earlier = $this->latestCopyOf('structure', (string) $this->payload('template'));
        $valueLists = (int) ValueList::withTrashed()->where('account_id', $this->user->account_id)->max('id');
        $entityTypes = (int) EntityType::withTrashed()->where('account_id', $this->user->account_id)->max('id');

        $version = $earlier instanceof StructureVersion
            ? $this->nextVersionOf($earlier, $file, $file['template']['pages'])
            : new ImportTemplate(user: $this->user, raw: $raw)->execute()->structure?->versions()->sole();

        if (! $version instanceof StructureVersion) {
            $this->leaveOut(AccountImportReasonEnum::RefusedWhileWriting);

            return;
        }

        new PublishStructureVersion(
            user: $this->user,
            structureVersion: $version,
            changeNote: $version->previous_version_id === null ? null : __('Imported from an export.'),
        )->execute();

        $this->record = $version;
        $this->keptPayload = $this->whatTheCopyMade($version, $file['template']['pages'], $valueLists, $entityTypes);
    }

    /**
     * @param  array<string, mixed>  $file
     * @param  list<array<string, mixed>>  $pages
     */
    private function nextVersionOf(StructureVersion $earlier, array $file, array $pages): StructureVersion
    {
        $writer = new StructureWriter($this->user, $file);
        $writer->settleTheValueLists();

        $version = StructureVersion::query()->create([
            'account_id' => $this->user->account_id,
            'structure_id' => $earlier->structure_id,
            'version_number' => $earlier->version_number + 1,
            'status' => VersionStatusEnum::Draft,
            'change_note' => null,
            'published_at' => null,
            'retired_at' => null,
            'previous_version_id' => $earlier->id,
            'record_count' => 0,
        ]);

        foreach ($pages as $payload) {
            $page = StructureVersionPage::query()->create([
                'account_id' => $this->user->account_id,
                'structure_version_id' => $version->id,
                'key' => $payload['key'],
                'label' => TextSanitizer::plainText($payload['label']),
                'label_translation_key' => null,
                'position' => $payload['position'],
            ]);

            foreach ($payload['sections'] as $row) {
                $sectionVersion = $writer->section($row['section']);

                StructureVersionSection::query()->create([
                    'account_id' => $this->user->account_id,
                    'structure_version_id' => $version->id,
                    'structure_version_page_id' => $page->id,
                    'section_version_id' => $sectionVersion->id,
                    'position' => $row['position'],
                    'title_override' => TextSanitizer::nullablePlainText($row['title_override']),
                    'is_collapsed_by_default' => $row['is_collapsed_by_default'],
                ]);

                $sectionVersion->increment('usage_count');
            }
        }

        return $version;
    }

    private function writeAMonicaLifeEventType(): void
    {
        $document = $this->payload('document');

        if (! is_array($document)) {
            $this->leaveOut(AccountImportReasonEnum::RefusedWhileWriting);

            return;
        }

        $raw = json_encode($document, JSON_THROW_ON_ERROR);
        $file = StructureFileReader::read($raw, expecting: 'life_event_type');
        $pages = $file['life_event_type']['pages'];
        $earlier = $this->latestCopyOf('life_event_type', (string) $this->payload('type'));

        $own = $this->ownLifeEventType();

        if (! $earlier instanceof StructureVersion && $this->holdsEveryField($own, $pages) && $this->suggestsTheSameMode($own, $document)) {
            return;
        }

        $valueLists = (int) ValueList::withTrashed()->where('account_id', $this->user->account_id)->max('id');
        $entityTypes = (int) EntityType::withTrashed()->where('account_id', $this->user->account_id)->max('id');

        $version = $earlier instanceof StructureVersion
            ? $this->nextVersionOf($earlier, $file, $pages)
            : new ImportLifeEventType(user: $this->user, raw: $raw)->execute()->structure?->publishedVersion;

        if (! $version instanceof StructureVersion) {
            $this->leaveOut(AccountImportReasonEnum::RefusedWhileWriting);

            return;
        }

        if ($earlier instanceof StructureVersion) {
            new PublishStructureVersion(user: $this->user, structureVersion: $version, changeNote: __('Imported from an export.'))->execute();
        }

        $this->record = $version;
        $this->keptPayload = $this->whatTheCopyMade($version, $pages, $valueLists, $entityTypes);
    }

    /**
     * A type is only reused when the file does not say what it suggests, or says what the type already suggests.
     *
     * @param  array<array-key, mixed>  $document
     */
    private function suggestsTheSameMode(?LifeEventType $own, array $document): bool
    {
        $type = $document['life_event_type'] ?? [];

        return ! is_array($type)
            || ! array_key_exists('is_in_person', $type)
            || $type['is_in_person'] === $own?->is_in_person;
    }

    private function ownLifeEventType(): ?LifeEventType
    {
        $key = $this->payload('key');

        if (is_string($key)) {
            return LifeEventType::query()
                ->where('account_id', $this->user->account_id)
                ->where('key', $key)
                ->first();
        }

        return LifeEventType::query()
            ->where('account_id', $this->user->account_id)
            ->whereNull('key')
            ->where('name', (string) ($this->reference('life_event_types')[(string) $this->payload('type')] ?? ''))
            ->first();
    }

    /** @param list<array<string, mixed>> $pages */
    private function holdsEveryField(?LifeEventType $lifeEventType, array $pages): bool
    {
        $version = $lifeEventType?->structure?->publishedVersion;

        if (! $version instanceof StructureVersion) {
            return false;
        }

        $held = $this->fieldsByFilePath($version);

        foreach ($pages as $page) {
            foreach ($page['sections'] as $row) {
                foreach ($row['section']['fields'] as $field) {
                    $own = $held["{$row['section']['slug']}/{$field['key']}"] ?? null;

                    if (! $own instanceof Field || $own->type->value !== $field['type']) {
                        return false;
                    }
                }
            }
        }

        return true;
    }

    private function writeAMonicaRelationshipType(): void
    {
        $name = (string) $this->shortText($this->payload('name'));

        $isAlreadyThere = RelationshipType::query()
            ->where('account_id', $this->user->account_id)
            ->where('name', $name)
            ->exists();

        if ($isAlreadyThere) {
            return;
        }

        $categories = RelationshipCategory::query()->where('account_id', $this->user->account_id)->get();
        $wanted = $this->payload('category');

        $this->record = new CreateRelationshipType(
            user: $this->user,
            relationshipCategory: $categories->firstWhere('key', $wanted)
                ?? $categories->firstWhere('name', $wanted)
                ?? $categories->firstWhere('key', RelationshipCategoryEnum::Other->value)
                ?? $categories->firstOrFail(),
            name: $name,
            roleA: (string) $this->shortText($this->payload('role_a')),
            roleB: (string) $this->shortText($this->payload('role_b')),
            isSymmetric: (bool) $this->payload('is_symmetric', false),
        )->execute();
    }

    private function writeAMonicaContact(): void
    {
        if ($this->joinsMe($this->item->source_uuid)) {
            $me = $this->meOfTheVault();
            $this->writeIntoMe($me, fn () => $this->writeTheValuesAndAvatarOf($me));

            return;
        }

        $names = collect((array) $this->payload('name_representations', []))
            ->filter(fn (mixed $name): bool => is_array($name))
            ->values();

        $contact = new CreateContact(
            user: $this->user,
            vault: $this->vault(),
            structureVersion: $this->copyOf($this->payload('structure')),
            maidenName: $this->shortText($this->payload('maiden_name')),
            nickname: $this->shortText($this->payload('nickname')),
            isPartial: (bool) $this->payload('is_partial', false),
            isFavourite: (bool) $this->payload('is_favourite', false),
            nameRepresentations: $names->isEmpty() ? null : $names->map(fn (array $name): array => [
                ...Arr::only($name, ['kind', 'phonetic_system', 'formatted_name', 'prefix', 'given_name', 'additional_name', 'family_name', 'suffix', 'name_order']),
                'language' => $name['language_tag'] ?? null,
                'script' => $name['script_code'] ?? null,
            ])->all(),
            display: (int) $names->search(fn (array $name): bool => ($name['is_display'] ?? false) === true),
        )->execute();

        $this->record = $contact;
        $this->removeTheDefaultValues($contact);
        $this->writeKeepInTouch($contact);
        $this->writeTheValuesAndAvatarOf($contact);
    }

    private function writeKeepInTouch(Contact $contact): void
    {
        $keepInTouch = $this->payload('keep_in_touch');

        if (! is_array($keepInTouch)) {
            return;
        }

        $frequency = $keepInTouch['frequency'] ?? null;
        $frequency = is_string($frequency) ? RhythmFrequencyEnum::tryFrom($frequency) : null;
        $days = $frequency === RhythmFrequencyEnum::Days ? ($keepInTouch['days'] ?? null) : 1;

        if ($frequency === null || ! is_int($days) || $days < 1 || $days > RhythmFrequencyEnum::MAXIMUM_DAYS) {
            $this->valuesNotWritten++;

            return;
        }

        try {
            $startedOn = $this->exportedDate($keepInTouch['started_on'] ?? null);
            $snoozedUntil = $this->exportedDate($keepInTouch['snoozed_until'] ?? null);
        } catch (InvalidFormatException) {
            $this->valuesNotWritten++;

            return;
        }

        [$count, $unit] = $frequency->interval($days);

        // Written without CreateContactRhythm, which refuses a partial contact while Monica keeps the setting of one.
        ContactRhythm::query()->create([
            'contact_id' => $contact->id,
            'interval_count' => $count,
            'interval_unit' => $unit,
            'started_on' => $startedOn ?? CarbonImmutable::now($this->user->timezone)->toDateString(),
            'snoozed_until' => $snoozedUntil,
        ]);
    }

    private function writeTheValuesAndAvatarOf(Contact $contact): void
    {
        $this->updatingTheContactOnce($contact, fn () => $this->writeTheValues($contact, (array) $this->payload('values', [])));
        $this->putTheAvatar($contact, $this->fileOf($this->payload('avatar_file')));

        if ($this->valuesNotWritten > 0) {
            $this->reason = AccountImportReasonEnum::PartlyWritten;
        }
    }

    private function writeAnEntity(): void
    {
        $version = $this->copyOf($this->payload('structure'));
        $entityType = $version?->structure->entityType ?? EntityType::query()
            ->where('account_id', $this->user->account_id)
            ->where('slug', (string) $this->payload('entity_type'))
            ->first();
        $version ??= $entityType?->versionsOnOfferIn($this->vault())->first();

        if (! $entityType instanceof EntityType || ! $version instanceof StructureVersion) {
            $this->leaveOut(AccountImportReasonEnum::RefusedWhileWriting);

            return;
        }

        $entity = Entity::query()->create([
            'account_id' => $this->user->account_id,
            'vault_id' => $this->vault()->id,
            'entity_type_id' => $entityType->id,
            'structure_version_id' => $version->id,
            'name' => TextSanitizer::plainText((string) $this->shortText($this->payload('name'))),
            'avatar_colour' => Arr::random(Entity::AVATAR_COLOURS),
        ]);

        $version->increment('record_count');
        $entityType->increment('entity_count');

        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::EntityCreation,
            vault: $this->vault(),
            parameters: ['name' => $entity->name],
            loggable: $entity,
        );

        $this->record = $entity;
        $this->writeTheValues($entity, (array) $this->payload('values', []));

        $avatar = $this->fileOf($this->payload('avatar_file'));

        if ($avatar instanceof File) {
            $entity->avatar_file_id = $avatar->id;
            $entity->save();

            new AttachFile(user: $this->user, file: $avatar)->execute();
        }

        if ($this->valuesNotWritten > 0) {
            $this->reason = AccountImportReasonEnum::PartlyWritten;
        }
    }

    private function writeAMonicaLifeEvent(): void
    {
        $participants = collect((array) $this->payload('participants', []))
            ->map(fn (mixed $uuid): ?Contact => $this->contactOf($uuid))
            ->filter()
            ->values();

        if ($participants->isEmpty()) {
            $this->leaveOut(AccountImportReasonEnum::ContactNotInTheFile);

            return;
        }

        $duration = $this->payload('duration_in_minutes');
        $structure = (array) $this->payload('structure', []);
        $copy = $this->recordIdOf('life_event_type', ($structure['life_event_type'] ?? '').':'.($structure['version_number'] ?? ''));
        $version = $copy === null ? null : StructureVersion::query()->find($copy);
        $owner = $version?->structure->owner;

        $lifeEvent = new CreateLifeEvent(
            user: $this->user,
            vault: $this->vault(),
            contact: $participants->first(),
            lifeEventType: $owner instanceof LifeEventType ? $owner : $this->lifeEventTypeOf((string) $this->payload('type')),
            happenedOn: CarbonImmutable::parse((string) $this->payload('happened_on')),
            title: $this->shortText($this->payload('title')),
            narrative: $this->text($this->payload('narrative')),
            location: $this->shortText($this->payload('location')),
            durationInMinutes: is_int($duration) ? $duration : null,
            participants: $participants->slice(1)->values()->all(),
            createdFrom: LifeEventSourceEnum::Import,
            userWasThere: is_bool($this->payload('user_was_there')) ? $this->payload('user_was_there') : null,
            datePrecision: DatePrecisionEnum::tryFrom((string) $this->payload('date_precision')) ?? DatePrecisionEnum::Day,
            inPerson: is_bool($this->payload('is_in_person')) ? $this->payload('is_in_person') : null,
            endedOn: is_string($this->payload('ended_on')) ? CarbonImmutable::parse($this->payload('ended_on')) : null,
        )->execute();

        $lifeEvent->forceFill([
            'happened_at_time' => $this->payload('happened_at_time'),
            'timezone' => $this->payload('timezone'),
            'latitude' => $this->payload('latitude'),
            'longitude' => $this->payload('longitude'),
            'is_shareable' => (bool) $this->payload('is_shareable', false),
            'narrative_is_shareable' => (bool) $this->payload('narrative_is_shareable', false),
        ])->saveQuietly();

        if ($version instanceof StructureVersion && $lifeEvent->structure_version_id !== $version->id) {
            StructureVersion::query()->whereKey($lifeEvent->structure_version_id)->where('record_count', '>', 0)->decrement('record_count');
            $version->increment('record_count');

            $lifeEvent->structure_version_id = $version->id;
            $lifeEvent->saveQuietly();
            $lifeEvent->setRelation('structureVersion', $version);
        }

        $this->record = $lifeEvent;
        $this->writeTheValues($lifeEvent, (array) $this->payload('values', []));

        if ($this->valuesNotWritten > 0) {
            $this->reason = AccountImportReasonEnum::PartlyWritten;
        }
    }

    private function writeTheRelatedValues(): void
    {
        $record = $this->recordOf($this->payload('record'));

        if ($record === null) {
            $this->leaveOut(AccountImportReasonEnum::ContactNotInTheFile);

            return;
        }

        $write = fn () => $this->writeTheValues($record, (array) $this->payload('values', []));

        match (true) {
            $record instanceof Contact && $record->is_me => $this->writeIntoMe($record, $write),
            default => $write(),
        };

        if ($this->valuesNotWritten > 0) {
            $this->reason = AccountImportReasonEnum::PartlyWritten;
        }
    }

    private function writeAMonicaReminder(): void
    {
        $record = $this->recordOf($this->payload('record'));

        if ($record === null) {
            $this->leaveOut(AccountImportReasonEnum::ContactNotInTheFile);

            return;
        }

        $cadence = ReminderCadenceEnum::tryFrom((string) $this->payload('cadence')) ?? ReminderCadenceEnum::Once;
        $interval = max(1, min(Reminder::MAXIMUM_INTERVAL, (int) $this->payload('frequency_interval', 1)));
        $timeOfDay = $this->text($this->payload('time_of_day')) ?? Reminder::DEFAULT_TIME;
        $timezone = $this->text($this->payload('timezone'));
        $inactiveReason = ReminderInactiveReasonEnum::tryFrom((string) $this->payload('inactive_reason'));

        if ($this->payload('source') === ReminderSourceEnum::FieldValue->value) {
            $this->record = new CreateReminder(
                user: $this->user,
                fieldValue: $this->fieldValueOf($record, (array) $this->payload('value', [])),
                cadence: $cadence,
                timeOfDay: $timeOfDay,
                name: $this->shortText($this->payload('name')),
                frequencyInterval: $interval,
                timezone: $timezone,
                inactiveReason: $inactiveReason,
            )->execute();

            $this->writeTheTasksAskedBy($this->record, $this->item->payload ?? []);

            return;
        }

        $startsOn = CarbonImmutable::parse((string) $this->payload('starts_on'))->startOfDay();

        if (! $record instanceof Contact) {
            $this->leaveOut(AccountImportReasonEnum::RefusedWhileWriting);

            return;
        }

        if ($inactiveReason === null && $cadence === ReminderCadenceEnum::Once && $startsOn->toDateString() < CarbonImmutable::today($timezone ?? $this->user->timezone)->toDateString()) {
            $this->leaveOut(AccountImportReasonEnum::OneTimeReminderInThePast);

            return;
        }

        $this->record = new CreateManualReminder(
            user: $this->user,
            record: $record,
            name: $this->shortText($this->payload('name')) ?? __('Reminder'),
            startsOn: $startsOn->toDateString(),
            cadence: $cadence,
            timeOfDay: $timeOfDay,
            frequencyInterval: $interval,
            timezone: $timezone,
            allowPastStart: $cadence->recurs() || $inactiveReason !== null,
            inactiveReason: $inactiveReason,
        )->execute();

        $this->writeTheTasksAskedBy($this->record, $this->item->payload ?? []);
    }

    /**
     * Whether an exported reminder creates tasks, for whom, and the days it already did, so none of
     * them is done again.
     *
     * @param  array<array-key, mixed>  $exported
     */
    private function writeTheTasksAskedBy(Reminder $reminder, array $exported): void
    {
        $people = collect((array) ($exported['task_assignees'] ?? []));

        if (($exported['requires_action'] ?? false) === true) {
            new SetReminderTaskGeneration(
                user: $this->user,
                reminder: $reminder,
                requiresAction: true,
                assignees: $people->contains('owner') ? [$this->user->id] : [],
            )->execute();
        }

        $days = collect((array) ($exported['task_days'] ?? []))
            ->map(fn (mixed $day): ?string => $this->exportedDate($day)?->toDateString())
            ->filter()
            ->unique();

        foreach ($days->chunk(500) as $chunk) {
            TaskGeneration::query()->insertOrIgnore($chunk->map(fn (string $day): array => [
                'reminder_id' => $reminder->id,
                'local_date' => $day,
                'created_at' => now(),
                'updated_at' => now(),
            ])->values()->all());
        }

        if ($people->contains(fn (mixed $person): bool => $person !== 'owner')) {
            $this->valuesNotWritten++;
            $this->reason = AccountImportReasonEnum::PartlyWritten;
        }
    }

    /**
     * The reminder and day an exported task was created for. A reminder about a group is not an item
     * of its own: the item of its group kept which one it became.
     */
    private function writeTheOriginOf(Task $task): void
    {
        $origin = $this->payload('generated_from');

        if (! is_array($origin)) {
            return;
        }

        $source = is_string($origin['reminder'] ?? null) ? $origin['reminder'] : '';
        $day = $this->exportedDate($origin['date'] ?? null)?->toDateString();
        $reminderId = ($origin['group'] ?? null) === null
            ? $this->recordIdOf('reminder', $source)
            : AccountImportItem::query()
                ->where('account_import_id', $this->import->id)
                ->where('kind', 'group')
                ->where('source_uuid', $origin['group'])
                ->first()
                ?->payload['reminder_ids'][$source] ?? null;

        if ($reminderId === null || $day === null) {
            $this->valuesNotWritten++;

            return;
        }

        TaskGeneration::query()->updateOrCreate(['reminder_id' => $reminderId, 'local_date' => $day], ['task_id' => $task->id]);
    }

    private function writeAMonicaRelationship(): void
    {
        $contact = $this->contactOf($this->payload('contact'));
        $otherContact = $this->contactOf($this->payload('other_contact'));

        if (! $contact instanceof Contact || ! $otherContact instanceof Contact) {
            $this->leaveOut(AccountImportReasonEnum::ContactNotInTheFile);

            return;
        }

        try {
            $relationship = new CreateRelationship(
                user: $this->user,
                vault: $this->vault(),
                contact: $contact,
                relationshipType: $this->relationshipTypeOf((string) $this->payload('type')),
                otherContact: $otherContact,
                status: RelationshipStatusEnum::tryFrom((string) $this->payload('status')) ?? RelationshipStatusEnum::Current,
            )->execute();
        } catch (RelationshipIsAlreadyRecorded) {
            $this->leaveOut(AccountImportReasonEnum::RelationshipAlreadyRecorded);

            return;
        } catch (RelationshipWouldLoopParentage) {
            $this->leaveOut(AccountImportReasonEnum::ParentageLoop);

            return;
        }

        $relationship->forceFill([
            'started_on' => $this->payload('started_on'),
            'ended_on' => $this->payload('ended_on'),
            'notes' => $this->text($this->payload('notes')),
        ])->saveQuietly();

        $this->record = $relationship;
    }

    private function writeAMonicaGroup(): void
    {
        $name = $this->shortText($this->payload('name'));

        if ($name === null) {
            $this->leaveOut(AccountImportReasonEnum::RefusedWhileWriting);

            return;
        }

        $group = new CreateGroup(
            user: $this->user,
            vault: $this->vault(),
            name: $name,
            description: $this->text($this->payload('description')),
            startedOn: $this->exportedDate($this->payload('started_on')),
            startedPrecision: DatePrecisionEnum::tryFrom((string) $this->payload('started_precision')) ?? DatePrecisionEnum::Unknown,
            endedOn: $this->exportedDate($this->payload('ended_on')),
            endedPrecision: DatePrecisionEnum::tryFrom((string) $this->payload('ended_precision')) ?? DatePrecisionEnum::Unknown,
        )->execute();

        foreach ((array) $this->payload('members', []) as $member) {
            $member = is_array($member) ? $member : [];
            $contact = $this->contactOf($member['contact'] ?? null);

            if (! $contact instanceof Contact) {
                $this->valuesNotWritten++;

                continue;
            }

            try {
                new CreateGroupMembership(
                    user: $this->user,
                    vault: $this->vault(),
                    group: $group,
                    contact: $contact,
                    role: $this->shortText($member['role'] ?? null),
                    joinedOn: $this->exportedDate($member['joined_on'] ?? null),
                    joinedPrecision: DatePrecisionEnum::tryFrom((string) ($member['joined_precision'] ?? '')) ?? DatePrecisionEnum::Unknown,
                    leftOn: $this->exportedDate($member['left_on'] ?? null),
                    leftPrecision: DatePrecisionEnum::tryFrom((string) ($member['left_precision'] ?? '')) ?? DatePrecisionEnum::Unknown,
                )->execute();
            } catch (ContactIsAlreadyInTheGroup|MembershipEndsBeforeItStarts) {
                $this->valuesNotWritten++;
            }
        }

        $this->writeWhatTheGroupHolds($group);

        $this->record = $group;

        if ($this->valuesNotWritten > 0) {
            $this->reason = AccountImportReasonEnum::PartlyWritten;
        }
    }

    /**
     * The notes, files, activities and reminders an exported group carried. They travel inside the
     * group because the group is written after the life events and alongside the reminders.
     */
    private function writeWhatTheGroupHolds(Group $group): void
    {
        foreach ((array) $this->payload('notes', []) as $note) {
            $body = is_array($note) ? $this->text($note['body'] ?? null) : null;

            if ($body === null) {
                $this->valuesNotWritten++;

                continue;
            }

            $written = new CreateGroupNote(user: $this->user, vault: $this->vault(), group: $group, body: $body)->execute();
            $createdAt = $note['created_at'] ?? null;

            if (is_string($createdAt) && $createdAt !== '') {
                $written->forceFill(['created_at' => CarbonImmutable::parse($createdAt)])->saveQuietly();
            }
        }

        foreach ((array) $this->payload('files', []) as $uuid) {
            $file = $this->fileOf($uuid);

            if (! $file instanceof File) {
                $this->valuesNotWritten++;

                continue;
            }

            $attachment = GroupFile::query()->firstOrCreate(
                ['group_id' => $group->id, 'file_id' => $file->id],
                ['account_id' => $this->user->account_id, 'added_by_user_id' => $this->user->id],
            );

            if ($attachment->wasRecentlyCreated) {
                new AttachFile(user: $this->user, file: $file)->execute();
            }
        }

        $lifeEventIds = collect((array) $this->payload('life_events', []))
            ->map(fn (mixed $uuid): Contact|Entity|LifeEvent|null => $this->recordOf($uuid))
            ->filter(fn (mixed $record): bool => $record instanceof LifeEvent)
            ->map(fn (LifeEvent $lifeEvent): int => $lifeEvent->id)
            ->all();

        LifeEvent::query()->whereIn('id', $lifeEventIds)->update(['group_id' => $group->id]);

        foreach ((array) $this->payload('reminders', []) as $reminder) {
            $reminder = is_array($reminder) ? $reminder : [];
            $cadence = ReminderCadenceEnum::tryFrom((string) ($reminder['cadence'] ?? '')) ?? ReminderCadenceEnum::Once;
            $interval = max(1, min(Reminder::MAXIMUM_INTERVAL, (int) ($reminder['frequency_interval'] ?? 1)));
            $startsOn = CarbonImmutable::parse((string) ($reminder['starts_on'] ?? 'now'))->startOfDay();

            try {
                $written = new CreateManualReminder(
                    user: $this->user,
                    record: $group,
                    name: $this->shortText($reminder['name'] ?? null) ?? __('Reminder'),
                    startsOn: $startsOn->format('Y-m-d'),
                    cadence: $cadence,
                    timeOfDay: $this->text($reminder['time_of_day'] ?? null) ?? Reminder::DEFAULT_TIME,
                    frequencyInterval: $interval,
                    timezone: $this->text($reminder['timezone'] ?? null),
                    allowPastStart: $cadence->recurs(),
                )->execute();
            } catch (ReminderIsNotValid) {
                $this->valuesNotWritten++;

                continue;
            }

            $this->writeTheTasksAskedBy($written, $reminder);

            if (is_string($reminder['uuid'] ?? null)) {
                $this->keptPayload = ['reminder_ids' => [...($this->keptPayload['reminder_ids'] ?? []), $reminder['uuid'] => $written->id]];
            }
        }
    }

    private function writeAMonicaTask(): void
    {
        $title = $this->shortText($this->payload('name'));

        if ($title === null) {
            $this->leaveOut(AccountImportReasonEnum::RefusedWhileWriting);

            return;
        }

        $assignments = collect((array) $this->payload('assignees', []))->filter(fn (mixed $assignment): bool => is_array($assignment));
        $mine = $assignments->first(fn (array $assignment): bool => ($assignment['person'] ?? null) === 'owner');
        $this->valuesNotWritten += $assignments->count() - ($mine === null ? 0 : 1);

        $task = new CreateTask(
            user: $this->user,
            vault: $this->vault(),
            title: $title,
            description: $this->text($this->payload('description'), keepAsWritten: true),
            dueDate: $this->exportedDate($this->payload('due_date')),
            assignees: $mine === null ? [] : [$this->user->id],
        )->execute();

        $status = TaskStatusEnum::tryFrom((string) $this->payload('status')) ?? TaskStatusEnum::Pending;
        $isCompleted = $status === TaskStatusEnum::Completed;
        $isCancelled = $status === TaskStatusEnum::Cancelled;
        $createdAt = $this->exportedDate($this->payload('created_at')) ?? $task->created_at;

        $task->forceFill([
            'status' => $status,
            'created_by_user_id' => $this->ownerIdFrom($this->payload('created_by')),
            'completed_by_user_id' => $isCompleted ? $this->ownerIdFrom($this->payload('completed_by')) : null,
            'completed_at' => $isCompleted ? $this->exportedDate($this->payload('completed_at')) ?? $createdAt : null,
            'cancelled_by_user_id' => $isCancelled ? $this->ownerIdFrom($this->payload('cancelled_by')) : null,
            'cancelled_at' => $isCancelled ? $this->exportedDate($this->payload('cancelled_at')) ?? $createdAt : null,
            'is_sensitive' => $this->payload('is_sensitive') === true,
            'created_at' => $createdAt,
            'updated_at' => $this->exportedDate($this->payload('updated_at')) ?? $createdAt,
        ])->saveQuietly();

        if ($mine !== null) {
            $task->assignments()->update([
                'assigned_by_user_id' => $this->ownerIdFrom($mine['assigned_by'] ?? null),
                'created_at' => $this->exportedDate($mine['assigned_at'] ?? null) ?? $createdAt,
            ]);
        }

        $this->writeTheOriginOf($task);

        $this->record = $task;

        if ($this->valuesNotWritten > 0) {
            $this->reason = AccountImportReasonEnum::PartlyWritten;
        }
    }

    private function writeATaskLink(): void
    {
        $taskId = $this->recordIdOf('task', $this->payload('task'));
        $kind = TaskLinkKindEnum::tryFrom((string) $this->payload('kind'));
        $recordId = $kind === TaskLinkKindEnum::Contact
            ? $this->contactOf($this->payload('record'))?->id
            : $this->recordIdOf((string) $kind?->value, $this->payload('record'));

        if ($taskId === null || $kind === null || $recordId === null) {
            $this->leaveOut(AccountImportReasonEnum::RecordNotImported);

            return;
        }

        $this->record = TaskLink::query()->firstOrCreate(
            ['task_id' => $taskId, 'linkable_type' => $kind->morphClass(), 'linkable_id' => $recordId],
            ['created_by_user_id' => $this->ownerIdFrom($this->payload('created_by'))],
        );
    }

    /** A reminder that was only for people who do not come over goes to whoever imports it. */
    private function writeATaskReminder(): void
    {
        $task = Task::query()->find($this->recordIdOf('task', $this->payload('task')));

        if ($task === null) {
            $this->leaveOut(AccountImportReasonEnum::RecordNotImported);

            return;
        }

        $cadence = ReminderCadenceEnum::tryFrom((string) $this->payload('cadence')) ?? ReminderCadenceEnum::Once;
        $timezone = $this->text($this->payload('timezone'));
        $startsOn = CarbonImmutable::parse((string) $this->payload('starts_on'))->toDateString();
        $isClosed = $task->status !== TaskStatusEnum::Pending;

        if (! $isClosed && $cadence === ReminderCadenceEnum::Once && $startsOn < CarbonImmutable::today($timezone ?? $this->user->timezone)->toDateString()) {
            $this->leaveOut(AccountImportReasonEnum::OneTimeReminderInThePast);

            return;
        }

        $recipients = collect((array) $this->payload('recipients', []));

        $this->record = new CreateManualReminder(
            user: $this->user,
            record: $task,
            name: $this->shortText($this->payload('name')) ?? __('Reminder'),
            startsOn: $startsOn,
            cadence: $cadence,
            timeOfDay: $this->text($this->payload('time_of_day')) ?? Reminder::DEFAULT_TIME,
            frequencyInterval: max(1, min(Reminder::MAXIMUM_INTERVAL, (int) $this->payload('frequency_interval', 1))),
            timezone: $timezone,
            allowPastStart: $cadence->recurs() || $isClosed,
            inactiveReason: $isClosed ? ReminderInactiveReasonEnum::TaskClosed : null,
            recipients: $recipients->contains('owner') ? [$this->user->id] : null,
            notifiesAssignees: $this->payload('notifies_assignees') === true,
        )->execute();

        if ($recipients->contains(fn (mixed $person): bool => $person !== 'owner')) {
            $this->reason = AccountImportReasonEnum::PartlyWritten;
        }
    }

    private function writeATaskRelationship(): void
    {
        $task = Task::query()->find($this->recordIdOf('task', $this->payload('task')));
        $relatedTask = Task::query()->find($this->recordIdOf('task', $this->payload('related_task')));
        $type = TaskRelationshipTypeEnum::tryFrom((string) $this->payload('type'));

        if ($task === null || $relatedTask === null || $type === null) {
            $this->leaveOut(AccountImportReasonEnum::RecordNotImported);

            return;
        }

        try {
            $relationship = new CreateTaskRelationship(user: $this->user, task: $task, relatedTask: $relatedTask, type: $type)->execute();
        } catch (ValidationException) {
            $this->leaveOut(AccountImportReasonEnum::TaskLoop);

            return;
        }

        $relationship->created_by_user_id = $this->ownerIdFrom($this->payload('created_by'));
        $relationship->saveQuietly();

        $this->record = $relationship;
    }

    private function ownerIdFrom(mixed $person): ?int
    {
        return $person === 'owner' ? $this->user->id : null;
    }

    private function exportedDate(mixed $date): ?CarbonImmutable
    {
        return is_string($date) && $date !== '' ? CarbonImmutable::parse($date) : null;
    }

    /** @param array<mixed> $values */
    private function writeTheValues(Contact|Entity|LifeEvent $record, array $values): void
    {
        $fields = $this->fieldsByFilePath($record->structureVersion);
        $rows = [];
        $filled = [];

        foreach (collect($values)->filter(fn (mixed $value): bool => is_array($value))->sortBy(fn (array $value): int => (int) ($value['row'] ?? 0)) as $value) {
            $field = $fields[($value['section'] ?? '').'/'.($value['field'] ?? '')] ?? null;

            if (! $field instanceof Field) {
                $this->valuesNotWritten++;

                continue;
            }

            if ($this->meAlreadyHolds($record, $field)) {
                continue;
            }

            try {
                $repeater = $field->parent;
                $row = null;

                if ($repeater instanceof Field) {
                    $at = $repeater->id.'/'.($value['row'] ?? '');

                    if (! isset($rows[$at]) || isset($filled[$at][$field->id])) {
                        $rows[$at] = $this->rowOf($record, $repeater, $value['row'] ?? null);
                        $filled[$at] = [];
                    }

                    $row = $rows[$at];
                    $filled[$at][$field->id] = true;
                }

                $this->setAnExportedValue($record, $field, $row, $value);
            } catch (NotEnoughStorageLeft $exception) {
                throw $exception;
            } catch (Throwable $exception) {
                Log::warning('Left out a value an import could not write.', [
                    'import' => $this->import->id,
                    'item' => $this->item->id,
                    'field' => $field->key,
                    'exception' => $exception->getMessage(),
                ]);

                $this->valuesNotWritten++;
            }
        }
    }

    /** @param array<string, mixed> $value */
    private function setAnExportedValue(Contact|Entity|LifeEvent $record, Field $field, ?FieldValueRow $row, array $value): void
    {
        $column = $field->type->valueColumn();
        $items = collect((array) ($value['list_items'] ?? []))
            ->map(fn (mixed $name): ?ValueListItem => $this->itemOf($field, $name) ?? $this->choiceAddedTo($field, $name))
            ->filter()
            ->values()
            ->all();
        $chosenItem = $column === 'value_list_item_id' ? ($items[0] ?? null) : null;

        new SetFieldValue(
            user: $this->user,
            valuable: $record,
            field: $field,
            row: $row,
            value: $value['value'] ?? null,
            valueListItem: $field->type->usesALabelList()
                ? $this->itemOf($field, $value['label'] ?? null)
                : $chosenItem,
            labelWording: $this->shortText($value['label_wording'] ?? null),
            valueListItems: $column === 'value_list_item_ids' ? $items : [],
            file: $this->fileOf($value['file'] ?? null),
            relatedContact: $this->contactOf($value['related_contact'] ?? null),
            relatedEntity: $this->entityOf($value['related_entity'] ?? null),
            yearIsUnknown: (bool) ($value['year_is_unknown'] ?? false),
            monthIsUnknown: (bool) ($value['month_is_unknown'] ?? false),
            writesToTheJournal: false,
            calendarDate: $this->calendarDateOf($value),
            keepAsWritten: $record instanceof Contact && $field->key === 'note' && $field->parent?->key === 'notes',
        )->execute();
    }

    /**
     * The date of a value written in another calendar. A file written before calendars existed,
     * or naming one this Monica does not know, gives none, and the value is read as Gregorian.
     *
     * @param  array<string, mixed>  $value
     */
    private function calendarDateOf(array $value): ?CalendarDate
    {
        $calendar = CalendarSystemEnum::tryFrom(is_string($value['calendar'] ?? null) ? $value['calendar'] : '');
        $date = $value['calendar_date'] ?? null;

        if ($calendar === null || $calendar->isGregorian() || ! is_array($date)) {
            return null;
        }

        return new CalendarDate(
            calendar: $calendar,
            year: is_numeric($date['year'] ?? null) ? (int) $date['year'] : null,
            month: is_numeric($date['month'] ?? null) ? (int) $date['month'] : null,
            day: is_numeric($date['day'] ?? null) ? (int) $date['day'] : null,
            isLeapMonth: (bool) ($date['is_leap_month'] ?? false),
        );
    }

    private function choiceAddedTo(Field $field, mixed $name): ?ValueListItem
    {
        if (! is_string($name) || $field->valueList === null) {
            return null;
        }

        try {
            $item = new FindOrCreateValueListItem(user: $this->user, valueList: $field->valueList, wording: $name)->execute();
        } catch (AuthorizationException|ValueListItemIsStopped) {
            return null;
        }

        if ($item->wasRecentlyCreated) {
            $this->keptPayload = [
                ...($this->keptPayload ?? []),
                'value_list_items' => [...($this->keptPayload['value_list_items'] ?? []), $item->id],
            ];
        }

        return $item;
    }

    private function rowOf(Contact|Entity|LifeEvent $record, Field $repeater, mixed $position): FieldValueRow
    {
        $row = new CreateFieldValueRow(user: $this->user, valuable: $record, field: $repeater, writesToTheJournal: false)->execute();

        if (is_int($position)) {
            $row->position = $position;
            $row->save();
        }

        return $row;
    }

    private function removeTheDefaultValues(Contact $contact): void
    {
        $defaults = FieldValue::query()
            ->where('valuable_type', $contact->getMorphClass())
            ->where('valuable_id', $contact->id)
            ->get();

        foreach ($defaults as $default) {
            new DestroyFieldValue(user: $this->user, fieldValue: $default, writesToTheJournal: false)->execute();
        }
    }

    /** @return array<string, Field> */
    private function fieldsByFilePath(StructureVersion $version): array
    {
        $slugs = array_flip($this->sectionsOf($version));
        $byPath = [];

        foreach ($version->assembly()->with(['sectionVersion.section', 'sectionVersion.fields'])->get() as $row) {
            $section = $slugs[$row->section_version_id] ?? $row->sectionVersion->section->slug;

            foreach ($row->sectionVersion->fields as $field) {
                $byPath["{$section}/{$field->key}"] = $field;
            }
        }

        return $byPath;
    }

    /** @return array<string, int> */
    private function sectionsOf(StructureVersion $version): array
    {
        $payload = AccountImportItem::query()
            ->where('account_import_id', $this->import->id)
            ->where('record_type', $version->getMorphClass())
            ->where('record_id', $version->getKey())
            ->value('payload');

        return is_array($payload) ? (array) ($payload['sections'] ?? []) : [];
    }

    /**
     * @param  list<array<string, mixed>>  $pages
     * @return array{sections: array<string, int>, value_lists: list<int>, entity_types: list<int>}
     */
    private function whatTheCopyMade(StructureVersion $version, array $pages, int $valueLists, int $entityTypes): array
    {
        $slugs = collect($pages)->flatMap(fn (array $page): array => array_map(
            fn (array $row): string => (string) ($row['section']['slug'] ?? ''),
            $page['sections'],
        ));

        $placed = StructureVersionSection::query()
            ->where('structure_version_id', $version->id)
            ->orderBy('structure_version_page_id')
            ->orderBy('id')
            ->pluck('section_version_id');

        return [
            'sections' => $slugs->combine($placed)->all(),
            'value_lists' => ValueList::withTrashed()->where('account_id', $this->user->account_id)->where('id', '>', $valueLists)->pluck('id')->all(),
            'entity_types' => EntityType::withTrashed()->where('account_id', $this->user->account_id)->where('id', '>', $entityTypes)->pluck('id')->all(),
        ];
    }

    private function latestCopyOf(string $kind, string $owner): ?StructureVersion
    {
        $id = AccountImportItem::query()
            ->where('account_import_id', $this->import->id)
            ->where('kind', $kind)
            ->whereRaw('substr(source_uuid, 1, ?) = ?', [mb_strlen($owner) + 1, "{$owner}:"])
            ->whereNotNull('record_id')
            ->orderByDesc('position')
            ->value('record_id');

        return $id === null ? null : StructureVersion::query()->find($id);
    }

    private function copyOf(mixed $structure): ?StructureVersion
    {
        if (! is_array($structure)) {
            return null;
        }

        $id = $this->recordIdOf('structure', ($structure['template'] ?? '').':'.($structure['version_number'] ?? ''));

        return $id === null ? null : StructureVersion::query()->find($id);
    }

    private function lifeEventTypeOf(string $type): LifeEventType
    {
        $own = $this->reference('life_event_types')[$type] ?? null;

        return LifeEventType::query()
            ->where('account_id', $this->user->account_id)
            ->where(is_string($own) ? 'name' : 'key', $own ?? $type)
            ->firstOrFail();
    }

    private function relationshipTypeOf(string $type): RelationshipType
    {
        $copy = $this->recordIdOf('relationship_type', $type);

        if ($copy !== null) {
            return RelationshipType::query()->findOrFail($copy);
        }

        $own = $this->reference('relationship_types')[$type] ?? null;

        return RelationshipType::query()
            ->where('account_id', $this->user->account_id)
            ->where(is_string($own) ? 'name' : 'key', $own ?? $type)
            ->firstOrFail();
    }

    /** @param array<string, mixed> $value */
    private function fieldValueOf(Contact|Entity|LifeEvent $record, array $value): FieldValue
    {
        $field = $this->fieldsByFilePath($record->structureVersion)[($value['section'] ?? '').'/'.($value['field'] ?? '')] ?? null;
        $row = $value['row'] ?? null;

        return FieldValue::query()
            ->where('valuable_type', $record->getMorphClass())
            ->where('valuable_id', $record->id)
            ->where('field_id', $field?->id)
            ->when(is_int($row), fn ($query) => $query->whereHas('row', fn ($query) => $query->where('position', $row)))
            ->firstOrFail();
    }

    private function recordOf(mixed $sourceUuid): Contact|Entity|LifeEvent|null
    {
        if (! is_string($sourceUuid) || $sourceUuid === '') {
            return null;
        }

        if ($this->isWrittenIntoMe($sourceUuid)) {
            return $this->meOfTheVault();
        }

        $record = AccountImportItem::query()
            ->where('account_import_id', $this->import->id)
            ->whereIn('kind', ['contact', 'entity', 'life_event'])
            ->where('source_uuid', $sourceUuid)
            ->whereNotNull('record_id')
            ->first()
            ?->record;

        return $record instanceof Contact || $record instanceof Entity || $record instanceof LifeEvent ? $record : null;
    }
}
