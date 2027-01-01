<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\CalendarSystemEnum;
use App\Enums\FieldTypeEnum;
use App\Enums\RelationTargetEnum;
use App\Enums\ReminderCadenceEnum;
use App\Enums\ReminderInactiveReasonEnum;
use App\Enums\UserActionEnum;
use App\Enums\ValueListEnum;
use App\Exceptions\DateFallsOutsideItsCalendar;
use App\Exceptions\FieldIsRequired;
use App\Exceptions\ReminderNeedsADate;
use App\Exceptions\SectionValuesChanged;
use App\Helpers\CalendarDate;
use App\Helpers\CountryCodes;
use App\Helpers\TextSanitizer;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\LifeEvent;
use App\Models\Reminder;
use App\Models\StructureVersionSection;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Rules\RecurringDateValue;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Save one section of a record: everything the template asks inside it, in one go.
 */
class SetFieldValues
{
    private int $written = 0;

    private bool $changed = false;

    /**
     * @param  array<int, mixed>  $values  what was typed, keyed by field id
     * @param  array<int, mixed>  $labels  the label picked beside a value, keyed by field id
     * @param  array<int, mixed>  $labelWordings  the wording typed when that label is the open one
     * @param  array<int, bool>  $yearIsUnknown
     * @param  array<int, bool>  $monthIsUnknown
     * @param  array<int, array<string, mixed>>  $reminders  what was asked of each date, keyed by field id
     * @param  array<int, int>  $keptFieldIds  the fields to leave exactly as they are, such as the sensitive ones the caller cannot see
     * @param  array<int, array<int, string>>  $newChoices  the wordings typed beside a multiselect, keyed by field id, found or added to its list
     * @param  array<int, int>  $keptReminderFieldIds  the dates whose reminder is left exactly as it is, because the caller said nothing about it
     * @param  bool  $removesAFileSentEmpty  whether a file field sent empty loses its file, as the API asks; a form's empty file input keeps it
     * @param  array<int, string|null>  $calendars  the calendar each recurring date is written in, keyed by field id; a date sent without one keeps the calendar it holds
     * @param  string|null  $fingerprint  the fingerprint of the section when its form was opened, or null to save whatever the section holds now
     */
    public function __construct(
        private readonly User $user,
        private readonly Contact|Entity|LifeEvent $record,
        private readonly StructureVersionSection $section,
        private readonly array $values,
        private readonly array $labels = [],
        private readonly array $labelWordings = [],
        private readonly array $yearIsUnknown = [],
        private readonly array $monthIsUnknown = [],
        private readonly array $reminders = [],
        private readonly array $keptFieldIds = [],
        private readonly array $newChoices = [],
        private readonly array $keptReminderFieldIds = [],
        private readonly bool $removesAFileSentEmpty = false,
        private readonly array $calendars = [],
        private readonly ?string $fingerprint = null,
    ) {}

    /** @var Collection<int, FieldValue> */
    private Collection $heldValues;

    /** @var Collection<int, ValueListItem> */
    private Collection $itemsInTheAccount;

    public function execute(): int
    {
        $this->validate();

        $fields = $this->fieldsInTheSection();

        $this->refuseAnEmptyRequiredField($fields);
        $this->refuseARowMissingARequiredField($fields);
        $this->refuseAReminderWithNoDate();

        DB::transaction(function () use ($fields): void {
            $this->refuseASectionChangedSince();

            Model::withoutTouchingOn([$this->record::class], function () use ($fields): void {
                $this->readWhatTheSectionHolds($fields);

                foreach ($fields as $field) {
                    $this->save($field);
                }

                foreach ($this->datesWhoseReminderMayChange() as $field) {
                    $this->saveTheReminder($field);
                }
            });

            if ($this->changed) {
                $this->record->touch();
            }
        });

        $this->log();

        return $this->written;
    }

    private function validate(): void
    {
        if ($this->record->account_id !== $this->user->account_id) {
            throw new ModelNotFoundException('This record is in another account.');
        }

        if ($this->section->structure_version_id !== $this->record->structure_version_id) {
            throw new InvalidArgumentException('This section belongs to another structure than the one the record renders from.');
        }
    }

    public static function fingerprint(Contact|Entity|LifeEvent $record, StructureVersionSection $section): string
    {
        $fieldIds = $section->sectionVersion->fields->pluck('id');

        $values = FieldValue::query()
            ->where('valuable_type', $record->getMorphClass())
            ->where('valuable_id', $record->id)
            ->whereIn('field_id', $fieldIds)
            ->orderBy('id')
            ->toBase()
            ->get()
            ->map(fn (object $value): array => Arr::except((array) $value, ['created_at', 'updated_at']));

        $reminders = Reminder::query()
            ->where('remindable_type', $record->getMorphClass())
            ->where('remindable_id', $record->id)
            ->whereIn('field_id', $fieldIds)
            ->orderBy('id')
            ->toBase()
            ->get(['id', 'name', 'cadence', 'frequency_interval', 'time_of_day', 'timezone', 'is_active']);

        return hash('sha256', json_encode([$values, $reminders], JSON_THROW_ON_ERROR));
    }

    private function refuseASectionChangedSince(): void
    {
        if ($this->fingerprint === null) {
            return;
        }

        // Two saves sent at once wait for each other here, so the second one reads what the first one wrote.
        $this->record->newQuery()->whereKey($this->record->id)->lockForUpdate()->first();

        if (! hash_equals(self::fingerprint($this->record, $this->section), $this->fingerprint)) {
            throw new SectionValuesChanged(__('This section changed since you opened it. It now shows the latest values, so make your change again.'));
        }
    }

    /** @return Collection<int, Field> */
    private function fieldsInTheSection(): Collection
    {
        return $this->section->sectionVersion->fields
            ->whereNull('parent_field_id')
            ->filter(fn (Field $field): bool => $field->type->hasAnInput())
            ->reject(fn (Field $field): bool => in_array($field->id, $this->keptFieldIds, true))
            ->values();
    }

    /** @param  Collection<int, Field>  $fields */
    private function readWhatTheSectionHolds(Collection $fields): void
    {
        $this->heldValues = FieldValue::query()
            ->where('valuable_type', $this->record->getMorphClass())
            ->where('valuable_id', $this->record->id)
            ->whereIn('field_id', $fields->pluck('id'))
            ->whereNull('field_value_row_id')
            ->get()
            ->keyBy('field_id');

        $itemIds = $fields
            ->flatMap(fn (Field $field): array => [
                ...($field->type === FieldTypeEnum::Select || $field->type === FieldTypeEnum::Radio ? [$this->given($field)] : []),
                ...($field->type === FieldTypeEnum::Multiselect && is_array($this->given($field)) ? $this->given($field) : []),
                ...($field->type->usesALabelList() ? [$this->labels[$field->id] ?? null] : []),
            ])
            ->filter(fn (mixed $id): bool => filter_var($id, FILTER_VALIDATE_INT) !== false)
            ->map(intval(...))
            ->unique()
            ->values();

        $this->itemsInTheAccount = $itemIds->isEmpty()
            ? new Collection
            : ValueListItem::query()
                ->whereIn('id', $itemIds)
                ->where('account_id', $this->user->account_id)
                ->get()
                ->keyBy('id');
    }

    /** @param  Collection<int, Field>  $fields */
    private function refuseAnEmptyRequiredField(Collection $fields): void
    {
        $missing = $fields->first(
            fn (Field $field): bool => $field->is_required
                && ! $this->keepsTheFileLeftOut($field, $this->values)
                && $this->nothingWasGivenFor($field),
        );

        if ($missing instanceof Field) {
            throw new FieldIsRequired("{$missing->label} has to be filled in.");
        }
    }

    /** @param  Collection<int, Field>  $fields */
    private function refuseARowMissingARequiredField(Collection $fields): void
    {
        foreach ($fields->filter(fn (Field $field): bool => $field->type->isRepeater()) as $repeater) {
            $given = $this->given($repeater);
            $children = $this->childrenOf($repeater);
            $required = $repeater->children->filter(fn (Field $child): bool => $child->is_required && $child->type->storesValue());

            foreach (is_array($given) ? $given : [] as $repetition) {
                $values = is_array($repetition['values'] ?? null) ? $repetition['values'] : [];

                if ($this->nothingWasFilledIn($children, $values)) {
                    continue;
                }

                $isHeld = ($repetition['id'] ?? null) !== null && $repetition['id'] !== '';

                $missing = $required->first(
                    fn (Field $child): bool => $child->is_required
                        && ! ($isHeld && $this->keepsTheFileLeftOut($child, $values))
                        && $this->isBlank($values[$child->id] ?? null),
                );

                if ($missing instanceof Field) {
                    throw new FieldIsRequired("{$missing->label} has to be filled in.");
                }
            }
        }
    }

    /** @return Collection<int, Field> */
    private function datesWhoseReminderMayChange(): Collection
    {
        return $this->section->sectionVersion->fields
            ->whereNull('parent_field_id')
            ->filter(fn (Field $field): bool => $field->type->canDriveAReminder())
            ->reject(fn (Field $field): bool => in_array($field->id, $this->keptReminderFieldIds, true))
            ->reject(fn (Field $field): bool => in_array($field->id, $this->keptFieldIds, true) && ! array_key_exists($field->id, $this->reminders))
            ->values();
    }

    private function refuseAReminderWithNoDate(): void
    {
        $asked = $this->datesWhoseReminderMayChange()->first(
            fn (Field $field): bool => $this->wantsAReminderOn($field) && $this->hasNoDate($field),
        );

        if ($asked instanceof Field) {
            throw new ReminderNeedsADate("There is no date in {$asked->label} to be reminded of.");
        }
    }

    private function hasNoDate(Field $field): bool
    {
        if (in_array($field->id, $this->keptFieldIds, true)) {
            return $this->valueOn($field)?->holdsADate() !== true;
        }

        return $this->isBlank($this->given($field));
    }

    private function saveTheReminder(Field $field): void
    {
        if (! $field->type->canDriveAReminder()) {
            return;
        }

        $rule = $this->ruleOn($field);
        $value = $this->valueOn($field);

        if ($value?->holdsADate() !== true) {
            if ($rule instanceof Reminder && $rule->is_active) {
                new DeactivateReminders(
                    user: $this->user,
                    subject: $rule,
                    reason: ReminderInactiveReasonEnum::ValueCleared,
                )->execute();
            }

            return;
        }

        if (! $this->wantsAReminderOn($field)) {
            if ($rule instanceof Reminder) {
                new DestroyReminder(user: $this->user, reminder: $rule)->execute();
            }

            return;
        }

        if ($rule instanceof Reminder && $rule->field_value_id === $value->id
            && $rule->inactive_reason === ReminderInactiveReasonEnum::CalendarNotSupported) {
            // The browser omits the selected weekly or monthly option while it is disabled.
            if ($this->asked($field, 'recurs') === null) {
                return;
            }

            $this->changeTheRule($field, $rule);
            new ReactivateReminders(
                user: $this->user,
                subject: $rule,
                reason: ReminderInactiveReasonEnum::CalendarNotSupported,
            )->execute();

            return;
        }

        if ($rule instanceof Reminder && $rule->field_value_id === $value->id
            && ($rule->is_active || $rule->inactive_reason === ReminderInactiveReasonEnum::ContactDeceased)) {
            $this->changeTheRule($field, $rule);

            return;
        }

        if ($rule instanceof Reminder) {
            new DestroyReminder(user: $this->user, reminder: $rule)->execute();
        }

        $made = $this->makeTheRule($field, $value);

        if ($rule?->requires_action_from !== null) {
            new SetReminderTaskGeneration(
                user: $this->user,
                reminder: $made,
                requiresAction: true,
                assignees: array_values($rule->taskAssignees()->pluck('users.id')->all()),
            )->execute();
        }
    }

    private function makeTheRule(Field $field, FieldValue $value): Reminder
    {
        return new CreateReminder(
            user: $this->user,
            fieldValue: $value,
            cadence: $this->cadenceFor($field),
            timeOfDay: $this->timeFor($field),
            name: $this->asked($field, 'name'),
            frequencyInterval: (int) ($this->asked($field, 'interval') ?? 1),
            timezone: $this->asked($field, 'timezone'),
        )->execute();
    }

    private function changeTheRule(Field $field, Reminder $rule): void
    {
        new UpdateReminder(
            user: $this->user,
            reminder: $rule,
            cadence: $this->cadenceFor($field),
            timeOfDay: $this->timeFor($field),
            name: $this->asked($field, 'name'),
            frequencyInterval: (int) ($this->asked($field, 'interval') ?? 1),
            timezone: $this->asked($field, 'timezone'),
        )->execute();
    }

    private function ruleOn(Field $field): ?Reminder
    {
        return Reminder::query()
            ->where('account_id', $this->user->account_id)
            ->where('remindable_type', $this->record->getMorphClass())
            ->where('remindable_id', $this->record->id)
            ->where('field_id', $field->id)
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->first();
    }

    private function valueOn(Field $field): ?FieldValue
    {
        return FieldValue::query()
            ->where('valuable_type', $this->record->getMorphClass())
            ->where('valuable_id', $this->record->id)
            ->where('field_id', $field->id)
            ->whereNull('field_value_row_id')
            ->first();
    }

    private function wantsAReminderOn(Field $field): bool
    {
        return filter_var($this->asked($field, 'on') ?? false, FILTER_VALIDATE_BOOLEAN);
    }

    private function cadenceFor(Field $field): ReminderCadenceEnum
    {
        if (! filter_var($this->asked($field, 'recurs') ?? false, FILTER_VALIDATE_BOOLEAN)) {
            return ReminderCadenceEnum::Once;
        }

        return ReminderCadenceEnum::tryFrom((string) $this->asked($field, 'cadence')) ?? ReminderCadenceEnum::Yearly;
    }

    private function timeFor(Field $field): string
    {
        return $this->asked($field, 'time') ?? Reminder::DEFAULT_TIME;
    }

    private function asked(Field $field, string $key): ?string
    {
        $value = $this->reminders[$field->id][$key] ?? null;

        return $value === null || $value === '' ? null : (string) $value;
    }

    private function save(Field $field): void
    {
        if ($field->type->isRepeater()) {
            $this->saveTheRepetitions($field);

            return;
        }

        $this->saveOne(
            $field,
            $this->withTheNewChoices($field, $this->given($field)),
            null,
            $this->labels[$field->id] ?? null,
            $this->labelWordings[$field->id] ?? null,
            wasSent: array_key_exists($field->id, $this->values),
            calendar: $this->calendars[$field->id] ?? null,
        );
    }

    private function saveOne(Field $field, mixed $given, ?FieldValueRow $row, mixed $label = null, mixed $wording = null, ?bool $yearIsUnknown = null, bool $wasSent = false, ?string $calendar = null): void
    {
        if ($field->type->holdsAFile()) {
            $this->saveTheFile($field, $given, $row, $wasSent);

            return;
        }

        if ($this->isBlank($given)) {
            $this->clear($field, $row);

            return;
        }

        if ($field->type->isRelation()) {
            $this->saveTheRelation($field, (string) $given, $row);

            return;
        }

        $address = is_array($given) ? $given : [];
        $yearIsUnknown ??= (bool) ($this->yearIsUnknown[$field->id] ?? false);
        $calendarDate = $this->calendarDateFor($field, $given, $row, $calendar, $yearIsUnknown);

        $value = new SetFieldValue(
            user: $this->user,
            valuable: $this->record,
            field: $field,
            row: $row,
            value: match (true) {
                $calendarDate instanceof CalendarDate => null,
                $field->type === FieldTypeEnum::Address => $this->addressFor($field, $address, $row),
                default => $this->scalarFor($field, $given),
            },
            valueListItem: $this->chosenItem($field, $given) ?? $this->chosenLabel($field, $label),
            labelWording: $wording === null ? null : (string) $wording,
            valueListItems: $this->chosenItems($field, $given),
            yearIsUnknown: $yearIsUnknown,
            monthIsUnknown: (bool) ($this->monthIsUnknown[$field->id] ?? false),
            writesToTheJournal: false,
            validateNumberRange: true,
            heldValues: $this->valuesHeldIn($row),
            calendarDate: $calendarDate,
        )->execute();

        $this->changed = $this->changed || $value->wasRecentlyCreated || $value->wasChanged();
        $this->written++;
    }

    /**
     * The date in the calendar it is written in, or null for a Gregorian date. A date sent
     * without a calendar keeps the one it holds: the same Gregorian day changes nothing, and
     * another complete day is converted into that calendar. A day without its year cannot be
     * converted, so it becomes Gregorian.
     */
    private function calendarDateFor(Field $field, mixed $given, ?FieldValueRow $row, ?string $calendar, bool $yearIsUnknown): ?CalendarDate
    {
        if ($field->type !== FieldTypeEnum::RecurringDate) {
            return null;
        }

        if ($calendar !== null) {
            return $this->calendarDateIn(CalendarSystemEnum::from($calendar), $given);
        }

        $held = $row instanceof FieldValueRow
            ? FieldValue::query()->where('field_value_row_id', $row->id)->where('field_id', $field->id)->first()
            : $this->heldValues->get($field->id);

        if (! $held instanceof FieldValue || $held->calendar_system->isGregorian()) {
            return null;
        }

        if (is_array($given)) {
            return $this->calendarDateIn($held->calendar_system, $given);
        }

        if ($given === $held->value_date?->format('Y-m-d')) {
            return $held->calendarDate();
        }

        if ($yearIsUnknown) {
            return null;
        }

        return $held->calendar_system->system()->fromGregorian(CarbonImmutable::parse((string) $given))
            ?? throw new DateFallsOutsideItsCalendar(__('This calendar covers :from to :to only.', ['from' => $held->calendar_system->coveredYears()[0], 'to' => $held->calendar_system->coveredYears()[1]]));
    }

    private function calendarDateIn(CalendarSystemEnum $calendar, mixed $given): ?CalendarDate
    {
        if ($calendar->isGregorian()) {
            return null;
        }

        if (! is_array($given)) {
            throw new InvalidArgumentException('A date in another calendar is given as its year, month and day.');
        }

        return new CalendarDate(
            calendar: $calendar,
            year: filter_var($given['year'] ?? null, FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE),
            month: filter_var($given['month'] ?? null, FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE),
            day: filter_var($given['day'] ?? null, FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE),
            isLeapMonth: filter_var($given['is_leap_month'] ?? false, FILTER_VALIDATE_BOOLEAN),
        );
    }

    private function saveTheRelation(Field $field, string $uuid, ?FieldValueRow $row): void
    {
        $pointsAtSomebody = $field->relation_target === RelationTargetEnum::Contact;

        $value = new SetFieldValue(
            user: $this->user,
            valuable: $this->record,
            field: $field,
            row: $row,
            relatedContact: $pointsAtSomebody
                ? Contact::query()->where('vault_id', $this->record->vault_id)->where('uuid', $uuid)->first()
                : null,
            relatedEntity: $pointsAtSomebody
                ? null
                : Entity::query()->where('vault_id', $this->record->vault_id)->where('uuid', $uuid)->first(),
            writesToTheJournal: false,
            heldValues: $this->valuesHeldIn($row),
        )->execute();

        $this->changed = $this->changed || $value->wasRecentlyCreated || $value->wasChanged();
        $this->written++;
    }

    private function saveTheFile(Field $field, mixed $given, ?FieldValueRow $row, bool $wasSent): void
    {
        if (! $given instanceof UploadedFile) {
            if ($this->removesAFileSentEmpty && $wasSent && $this->isBlank($given)) {
                $this->clear($field, $row);
            }

            return;
        }

        $file = new CreateFile(
            user: $this->user,
            upload: $given,
            vault: $this->record->vault,
            shrinkPhoto: $field->type === FieldTypeEnum::Image,
        )->execute();

        new SetFieldValue(
            user: $this->user,
            valuable: $this->record,
            field: $field,
            row: $row,
            file: $file,
            writesToTheJournal: false,
            heldValues: $this->valuesHeldIn($row),
        )->execute();

        $this->changed = true;
        $this->written++;
    }

    private function saveTheRepetitions(Field $field): void
    {
        $given = $this->given($field);
        $submitted = is_array($given) ? $given : [];
        $existing = $this->repetitionsOf($field);
        $held = $existing->count();
        $children = $this->childrenOf($field);
        $kept = [];
        $ordered = [];

        ksort($submitted, SORT_NUMERIC);

        foreach ($submitted as $repetition) {
            if (! is_array($repetition)) {
                continue;
            }

            $values = is_array($repetition['values'] ?? null) ? $repetition['values'] : [];
            $labels = is_array($repetition['labels'] ?? null) ? $repetition['labels'] : [];
            $wordings = is_array($repetition['label_wordings'] ?? null) ? $repetition['label_wordings'] : [];
            $unknownYears = is_array($repetition['unknown_year'] ?? null) ? $repetition['unknown_year'] : [];
            $calendars = is_array($repetition['calendars'] ?? null) ? $repetition['calendars'] : [];
            $row = $existing->get((int) ($repetition['id'] ?? 0));

            if ($row === null && $this->nothingWasFilledIn($children, $values)) {
                continue;
            }

            if ($row === null) {
                $row = new CreateFieldValueRow(
                    user: $this->user,
                    valuable: $this->record,
                    field: $field,
                    writesToTheJournal: false,
                    heldRepetitions: $held,
                )->execute();

                $held++;
            }

            $kept[] = $row->id;
            $ordered[] = $row;

            foreach ($children as $child) {
                $this->saveOne(
                    $child,
                    $values[$child->id] ?? null,
                    $row,
                    $labels[$child->id] ?? null,
                    $wordings[$child->id] ?? null,
                    array_key_exists($child->id, $unknownYears) ? (bool) $unknownYears[$child->id] : null,
                    array_key_exists($child->id, $values),
                    $calendars[$child->id] ?? null,
                );
            }
        }

        foreach ($existing as $row) {
            if (in_array($row->id, $kept, true)) {
                continue;
            }

            new DestroyFieldValueRow(user: $this->user, row: $row, writesToTheJournal: false)->execute();

            $this->changed = true;
            $this->written++;
        }

        $this->numberTheRepetitions($ordered);
    }

    /** @param  list<FieldValueRow>  $ordered */
    private function numberTheRepetitions(array $ordered): void
    {
        foreach (array_values($ordered) as $index => $row) {
            $position = $index + 1;

            if ($row->position === $position) {
                continue;
            }

            $row->position = $position;
            $row->save();

            $this->changed = true;
        }
    }

    /** @return Collection<int, FieldValueRow> */
    private function repetitionsOf(Field $field): Collection
    {
        return FieldValueRow::query()
            ->where('valuable_type', $this->record->getMorphClass())
            ->where('valuable_id', $this->record->id)
            ->where('field_id', $field->id)
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->keyBy('id');
    }

    /** @return Collection<int, Field> */
    private function childrenOf(Field $field): Collection
    {
        return $field->children
            ->filter(fn (Field $child): bool => $child->type->hasAnInput() && ! $child->type->isRepeater())
            ->values();
    }

    /**
     * @param  Collection<int, Field>  $children
     * @param  array<int, mixed>  $values
     */
    private function nothingWasFilledIn(Collection $children, array $values): bool
    {
        return $children->every(fn (Field $child): bool => $this->isBlank($values[$child->id] ?? null));
    }

    /** @return Collection<int, FieldValue>|null */
    private function valuesHeldIn(?FieldValueRow $row): ?Collection
    {
        if (! $row instanceof FieldValueRow) {
            return $this->heldValues;
        }

        // A repetition added by this save holds nothing yet, and each of its fields is written once.
        return $row->wasRecentlyCreated ? new Collection : null;
    }

    private function clear(Field $field, ?FieldValueRow $row): void
    {
        $held = $this->valuesHeldIn($row);

        $existing = $held instanceof Collection
            ? $held->get($field->id)
            : FieldValue::query()
                ->where('valuable_type', $this->record->getMorphClass())
                ->where('valuable_id', $this->record->id)
                ->where('field_id', $field->id)
                ->where('field_value_row_id', $row->id)
                ->first();

        if ($existing === null) {
            return;
        }

        new DestroyFieldValue(user: $this->user, fieldValue: $existing, writesToTheJournal: false)->execute();

        $this->changed = true;
        $this->written++;
    }

    private function log(): void
    {
        if (! $this->changed) {
            return;
        }

        LogUserAction::dispatch(
            account: $this->user->account,
            user: $this->user,
            action: UserActionEnum::FieldValuesUpdate,
            vault: $this->record->vault,
            parameters: [
                'section' => $this->section->title_override ?? $this->section->sectionVersion->section->name,
                'name' => $this->record->name,
            ],
            loggable: $this->record,
        );
    }

    /** @param  array<int|string, mixed>  $values */
    private function keepsTheFileLeftOut(Field $field, array $values): bool
    {
        return $this->removesAFileSentEmpty
            && $field->type->holdsAFile()
            && ! array_key_exists($field->id, $values);
    }

    private function given(Field $field): mixed
    {
        return $this->values[$field->id] ?? null;
    }

    private function nothingWasGivenFor(Field $field): bool
    {
        $given = $this->given($field);

        if ($this->newChoicesFor($field) !== []) {
            return false;
        }

        if (! $field->type->isRepeater()) {
            return $this->isBlank($given);
        }

        if (! is_array($given) || $given === []) {
            return true;
        }

        $children = $this->childrenOf($field);

        foreach ($given as $repetition) {
            if (! is_array($repetition)) {
                continue;
            }

            if (($repetition['id'] ?? null) !== null && $repetition['id'] !== '') {
                return false;
            }

            if (! $this->nothingWasFilledIn($children, is_array($repetition['values'] ?? null) ? $repetition['values'] : [])) {
                return false;
            }
        }

        return true;
    }

    private function isBlank(mixed $given): bool
    {
        if (is_bool($given) || $given instanceof UploadedFile) {
            return false;
        }

        if (is_array($given)) {
            return RecurringDateValue::isEmptyControl($given) || array_all($given, fn (mixed $part): bool => $this->isBlank($part));
        }

        return $given === null || mb_trim((string) $given) === '';
    }

    private function scalarFor(Field $field, mixed $given): mixed
    {
        if ($field->type->usesValueList()) {
            return null;
        }

        return $field->type === FieldTypeEnum::Boolean ? filter_var($given, FILTER_VALIDATE_BOOLEAN) : $given;
    }

    /**
     * @param  array<string, mixed>  $given
     * @return array<string, mixed>
     */
    private function addressFor(Field $field, array $given, ?FieldValueRow $row): array
    {
        $country = $given['country'] ?? '';
        $typedName = TextSanitizer::nullablePlainText(is_string($given['country_name'] ?? null) ? $given['country_name'] : null);

        if ($typedName !== null) {
            return array_merge($given, ['country' => $typedName, 'country_code' => null]);
        }

        if ($country === 'keep') {
            $stored = FieldValue::query()
                ->where('valuable_type', $this->record->getMorphClass())
                ->where('valuable_id', $this->record->id)
                ->where('field_id', $field->id)
                ->where('field_value_row_id', $row?->id)
                ->first();

            return array_merge($given, [
                'country' => (string) ($stored->value_json['country'] ?? ''),
                'country_code' => $stored->value_json['country_code'] ?? null,
            ]);
        }

        if ($country === '') {
            return array_merge($given, ['country' => '', 'country_code' => null]);
        }

        $countries = ValueList::query()
            ->where('account_id', $this->user->account_id)
            ->where('key', ValueListEnum::Countries->value)
            ->first();

        if (is_string($country) && preg_match('/^[A-Za-z]{2}$/', $country) === 1) {
            $code = mb_strtoupper($country);
            $name = CountryCodes::nameOf($code, app()->getLocale());

            if ($name === null) {
                throw new InvalidArgumentException("{$country} is not a country code.");
            }

            $favourite = ValueListItem::query()
                ->where('value_list_id', $countries?->id)
                ->where('is_active', true)
                ->orderBy('position')
                ->get()
                ->first(fn (ValueListItem $item): bool => $item->readsAsItsCountry() && $item->countryCode() === $code);

            if ($favourite === null) {
                return array_merge($given, ['country' => $name, 'country_code' => $code]);
            }

            $country = $favourite->id;
        }

        if (filter_var($country, FILTER_VALIDATE_INT) === false) {
            throw new InvalidArgumentException('A country is picked from the list of countries rather than typed.');
        }

        $item = ValueListItem::query()
            ->whereKey($country)
            ->where('account_id', $this->user->account_id)
            ->first();

        if ($item === null) {
            throw new ModelNotFoundException('This country is in another account.');
        }

        if ($item->value_list_id !== $countries?->id) {
            throw new InvalidArgumentException("The item {$item->label} is not on the list of countries.");
        }

        return array_merge($given, [
            'country' => $item->label,
            'country_code' => $item->readsAsItsCountry() ? $item->countryCode() : null,
        ]);
    }

    private function chosenLabel(Field $field, mixed $label): ?ValueListItem
    {
        if (! $field->type->usesALabelList() || $label === null || $label === '') {
            return null;
        }

        return $this->itemInTheAccount($label);
    }

    private function chosenItem(Field $field, mixed $given): ?ValueListItem
    {
        if ($field->type !== FieldTypeEnum::Select && $field->type !== FieldTypeEnum::Radio) {
            return null;
        }

        return $this->itemInTheAccount($given);
    }

    private function withTheNewChoices(Field $field, mixed $given): mixed
    {
        $wordings = $this->newChoicesFor($field);

        if ($field->type !== FieldTypeEnum::Multiselect || $wordings === [] || $field->valueList === null) {
            return $given;
        }

        $held = array_map(intval(...), $this->valueOn($field)->value_list_item_ids ?? []);
        $chosen = is_array($given) ? array_map(intval(...), $given) : [];

        foreach ($wordings as $wording) {
            $chosen[] = new FindOrCreateValueListItem(
                user: $this->user,
                valueList: $field->valueList,
                wording: $wording,
                heldItemIds: $held,
            )->execute()->id;
        }

        return array_values(array_unique($chosen));
    }

    /** @return list<string> */
    private function newChoicesFor(Field $field): array
    {
        $given = $this->newChoices[$field->id] ?? [];

        return array_values(array_filter(
            array_map(fn (mixed $wording): string => mb_trim((string) $wording), is_array($given) ? $given : []),
            fn (string $wording): bool => $wording !== '',
        ));
    }

    /** @return list<ValueListItem> */
    private function chosenItems(Field $field, mixed $given): array
    {
        if ($field->type !== FieldTypeEnum::Multiselect || ! is_array($given)) {
            return [];
        }

        $ids = array_map(fn (mixed $id): int|false => filter_var($id, FILTER_VALIDATE_INT), $given);
        $items = in_array(false, $ids, true) ? new Collection : $this->itemsInTheAccount->only($ids);

        if ($items->count() !== count(array_unique($given))) {
            $items = ValueListItem::query()
                ->whereIn('id', $given)
                ->where('account_id', $this->user->account_id)
                ->get();
        }

        $items = $items->sortBy('position')->values();

        if ($items->count() !== count(array_unique($given))) {
            throw new ModelNotFoundException('This item is in another account.');
        }

        return $items->all();
    }

    private function itemInTheAccount(mixed $id): ValueListItem
    {
        $item = filter_var($id, FILTER_VALIDATE_INT) === false
            ? null
            : $this->itemsInTheAccount->get((int) $id);

        $item ??= ValueListItem::query()
            ->whereKey($id)
            ->where('account_id', $this->user->account_id)
            ->first();

        if ($item === null) {
            throw new ModelNotFoundException('This item is in another account.');
        }

        return $item;
    }
}
