<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\CalendarSystemEnum;
use App\Enums\ContactNameKindEnum;
use App\Exceptions\NotEnoughRepetitions;
use App\Exceptions\TooManyRepetitions;
use App\Exceptions\ValueListItemIsStopped;
use App\Helpers\CalendarDate;
use App\Helpers\FlagState;
use App\Helpers\OwnedFields;
use App\Helpers\VCardFieldMatching;
use App\Http\Dav\VCardMerger;
use App\Http\Dav\VCardReader;
use App\Models\Contact;
use App\Models\ContactNameRepresentation;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\User;
use App\Models\ValueListItem;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Image\ImageException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Sabre\DAV\Exception\BadRequest;
use Sabre\VObject\Component;
use Sabre\VObject\Parameter;
use Sabre\VObject\Property;
use Sabre\VObject\Reader;

/**
 * Write a card a device saved into a record, and keep the card whole. What the structure has a
 * field for is written through the same actions the browser and the API call; what it has no field
 * for stays on the card, which the record keeps and the next read merges its values over.
 */
class ImportVCard
{
    private int $valuesLeftOnTheCard = 0;

    /** @var array<string, list<CalendarDate>> */
    private array $calendarDatesOnTheCard = [];

    public function __construct(
        private readonly User $user,
        private readonly Vault $vault,
        private readonly string $card,
        private readonly bool $reachesSensitiveFields = false,
        private readonly ?Contact $contact = null,
        private readonly ?string $davUri = null,
    ) {}

    public function valuesLeftOnTheCard(): int
    {
        return $this->valuesLeftOnTheCard;
    }

    public function execute(): Contact
    {
        $reader = new VCardReader($this->card);
        $previouslyHeld = $this->contact?->vcard_owned_values;
        $this->valuesLeftOnTheCard = $reader->valuesWithNoField();
        $this->calendarDatesOnTheCard = $this->calendarDatesOn($reader);

        return DB::transaction(function () use ($reader, $previouslyHeld): Contact {
            $contact = $this->writeTheName($reader);
            $deletedLines = [];

            Model::withoutTouchingOn([Contact::class], function () use ($reader, $contact, $previouslyHeld, &$deletedLines): void {
                $deletedLines = $this->writeTheFields($reader, $contact, $previouslyHeld, $this->setAsideSnapshots($contact));
                $this->restoreTheCalendarDates($contact);
                $this->writeTheCategories($reader, $contact);
            });

            $contact->updateTimestamps();
            $this->writeThePhoto($reader, $contact);
            $this->keepTheCard($contact, $reader, $deletedLines);

            return $contact->refresh();
        });
    }

    private function writeTheName(VCardReader $reader): Contact
    {
        $rows = array_slice($reader->nameRepresentations(), 0, UpdateContactNameRepresentations::MAXIMUM);

        if (collect($rows)->every(fn (array $row): bool => $row['kind'] === 'phonetic')) {
            $rows = array_slice([$this->borrowedName($reader), ...$rows], 0, UpdateContactNameRepresentations::MAXIMUM);
        }

        if ($this->contact === null) {
            return new CreateContact(
                user: $this->user,
                vault: $this->vault,
                nickname: $reader->nickname(),
                nameRepresentations: $rows,
                display: $this->preferredIn($rows),
            )->execute();
        }

        $nameCount = count($reader->propertiesOf('N'));
        $single = $nameCount === 1 && $rows[0]['kind'] !== 'phonetic' ? $rows[0] : $rows[$this->preferredIn($rows)];

        [$nameRepresentations, $display] = $nameCount > 1
            ? $this->everyNameFrom($rows)
            : $this->oneNameFrom($single);

        new UpdateContactNameRepresentations(
            user: $this->user,
            contact: $this->contact,
            nameRepresentations: $nameRepresentations,
            display: $display,
            nickname: $reader->nickname(),
            maidenName: $this->contact->maiden_name,
        )->execute();

        return $this->contact;
    }

    /**
     * @return array{kind: string, language: string|null, script: string|null, phonetic_system: string|null, formatted_name: string|null, prefix: string|null, given_name: string|null, additional_name: string|null, family_name: string|null, suffix: string|null, name_order: string|null, vcard_alt_id: string|null, vcard_property_id: string|null, is_preferred: bool}
     */
    private function borrowedName(VCardReader $reader): array
    {
        $email = $reader->first('EMAIL');
        $phone = $reader->first('TEL');

        $borrowed = collect([
            $reader->first('ORG')?->getParts()[0] ?? null,
            $reader->first('NICKNAME')?->getParts()[0] ?? null,
            $email === null ? null : $this->text($email),
            $phone === null ? null : $this->text($phone),
        ])
            ->map(fn (?string $candidate): string => mb_trim((string) $candidate))
            ->first(fn (string $candidate): bool => $candidate !== '');

        if ($borrowed === null) {
            throw new BadRequest('A card needs a name, an organisation, a nickname, an email address or a phone number.');
        }

        return [
            'kind' => 'written',
            'language' => null,
            'script' => null,
            'phonetic_system' => null,
            'formatted_name' => mb_substr($borrowed, 0, 255),
            'prefix' => null,
            'given_name' => null,
            'additional_name' => null,
            'family_name' => null,
            'suffix' => null,
            'name_order' => null,
            'vcard_alt_id' => null,
            'vcard_property_id' => null,
            'is_preferred' => false,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return array{0: list<array<string, mixed>>, 1: int}
     */
    private function everyNameFrom(array $rows): array
    {
        $existing = $this->contact->nameRepresentations()->get();
        $displayedUuid = $existing->firstWhere('id', $this->contact->display_name_representation_id)?->uuid;
        $taken = [];
        $seenPropertyIds = [];

        foreach ($rows as $index => $row) {
            $propertyId = in_array($row['vcard_property_id'], $seenPropertyIds, true) ? null : $row['vcard_property_id'];
            $seenPropertyIds[] = $propertyId;

            $match = $existing->first(fn (ContactNameRepresentation $representation): bool => $propertyId !== null
                && ! in_array($representation->id, $taken, true)
                && in_array($propertyId, [$representation->uuid, $representation->vcard_property_id], true));

            if ($match !== null) {
                $taken[] = $match->id;
            }

            $rows[$index] = [...$row, 'id' => $match?->uuid, 'vcard_property_id' => $match !== null && $match->uuid === $propertyId ? null : $propertyId];
        }

        $display = collect($rows)->search(fn (array $row): bool => $row['is_preferred']);

        if ($display === false) {
            $display = collect($rows)->search(fn (array $row): bool => $displayedUuid !== null && $row['id'] === $displayedUuid && $row['kind'] !== 'phonetic');
        }

        return [$rows, $display === false ? $this->preferredIn($rows) : $display];
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array{0: list<array<string, mixed>>, 1: int}
     */
    private function oneNameFrom(array $row): array
    {
        $existing = $this->contact->nameRepresentations()->get();
        $target = $existing->first(fn (ContactNameRepresentation $representation): bool => $row['vcard_property_id'] !== null
            && $representation->kind !== ContactNameKindEnum::Phonetic
            && in_array($row['vcard_property_id'], [$representation->uuid, $representation->vcard_property_id], true))
            ?? $existing->firstWhere('id', $this->contact->display_name_representation_id);

        $rows = [];
        $display = null;

        foreach ($existing as $index => $representation) {
            $current = ['id' => $representation->uuid, ...$representation->toComparable(), 'vcard_alt_id' => $representation->vcard_alt_id, 'vcard_property_id' => $representation->vcard_property_id];

            if ($target !== null && $representation->id === $target->id) {
                $current = [
                    ...$current,
                    'formatted_name' => $row['formatted_name'],
                    'prefix' => $row['prefix'],
                    'given_name' => $row['given_name'],
                    'additional_name' => $row['additional_name'],
                    'family_name' => $row['family_name'],
                    'suffix' => $row['suffix'],
                    'name_order' => $row['name_order'],
                    'language' => $row['language'] ?? $current['language'],
                    'script' => $row['script'] ?? $current['script'],
                ];
            }

            if ($representation->id === $this->contact->display_name_representation_id) {
                $display = $index;
            }

            $rows[] = $current;
        }

        if ($target === null) {
            $rows[] = $row;
            $display = count($rows) - 1;
        }

        return [$rows, $display ?? 0];
    }

    /** @param  list<array<string, mixed>>  $rows */
    private function preferredIn(array $rows): int
    {
        foreach ($rows as $index => $row) {
            if ($row['is_preferred']) {
                return $index;
            }
        }

        foreach ($rows as $index => $row) {
            if ($row['kind'] !== 'phonetic') {
                return $index;
            }
        }

        return 0;
    }

    /**
     * @param  array<string, list<string>>|null  $previouslyHeld
     * @param  array<string, list<string>>  $setAside
     * @return list<Property>
     */
    private function writeTheFields(VCardReader $reader, Contact $contact, ?array $previouslyHeld, array $setAside): array
    {
        $deletedLines = [];
        $matching = new VCardFieldMatching($contact, $this->reachesSensitiveFields);
        $values = $contact->fieldValues()
            ->attached()
            ->orderByRaw('field_value_row_id is null desc')
            ->orderBy('field_value_row_id')
            ->get();

        foreach ($matching->properties() as $property) {
            $lines = $reader->propertiesOf($property);
            $matched = $matching->match(
                $property,
                $lines,
                $values,
                fillsEmptyFields: $this->contact === null,
                fillableLines: $this->deviceLines($property, $lines, $previouslyHeld, $setAside),
                setAside: $setAside,
            );

            foreach ($matched['pairs'] as $pair) {
                $this->writeSlot($contact, $pair['field'], $pair['value'], $pair['line']);
            }

            foreach ($matched['unclaimed'] as $line) {
                if ($this->lineWasHeld($property, $line, $previouslyHeld) && ! $this->lineIsSetAside($property, $line, $setAside)) {
                    $deletedLines[] = $line;
                }
            }
        }

        return $deletedLines;
    }

    /**
     * @param  array<int, Property>  $lines
     * @param  array<string, list<string>>|null  $previouslyHeld
     * @param  array<string, list<string>>  $setAside
     * @return list<Property>
     */
    private function deviceLines(string $property, array $lines, ?array $previouslyHeld, array $setAside): array
    {
        if ($previouslyHeld === null) {
            return array_values($lines);
        }

        return array_values(array_filter(
            $lines,
            fn (Property $line): bool => ! $this->lineWasHeld($property, $line, $previouslyHeld) && ! $this->lineIsSetAside($property, $line, $setAside),
        ));
    }

    /** @param  array<string, list<string>>|null  $previouslyHeld */
    private function lineWasHeld(string $property, Property $line, ?array $previouslyHeld): bool
    {
        if ($previouslyHeld === null) {
            return false;
        }

        return VCardFieldMatching::lineMatchesSnapshots($property, $line, $previouslyHeld[$property] ?? []);
    }

    /** @param  array<string, list<string>>  $setAside */
    private function lineIsSetAside(string $property, Property $line, array $setAside): bool
    {
        return VCardFieldMatching::lineMatchesSnapshots($property, $line, $setAside[$property] ?? []);
    }

    /** @return array<string, list<string>> */
    private function setAsideSnapshots(Contact $contact): array
    {
        $values = $contact->fieldValues()
            ->with('field')
            ->where('is_detached', true)
            ->get();

        return VCardFieldMatching::snapshotsOfValues($values);
    }

    private function writeSlot(Contact $contact, Field $field, ?FieldValue $held, ?Property $onTheCard): void
    {
        $growable = $field->parent_field_id !== null;

        if ($onTheCard === null) {
            $this->removeTheValue($held);

            return;
        }

        $written = $this->valueOf($field, $onTheCard);

        if ($written['value'] === null) {
            $this->removeTheValue($held);

            return;
        }

        $repeater = $growable ? $field->parent : null;
        $inAnotherCalendar = $this->heldInAnotherCalendar($contact, $field, $held);
        $calendarDate = null;

        if ($inAnotherCalendar !== null) {
            if ($written['yearIsUnknown']) {
                return;
            }

            $calendarDate = $inAnotherCalendar->calendar_system->system()->fromGregorian(CarbonImmutable::parse($written['value']));

            if ($calendarDate === null) {
                return;
            }
        }

        if ($inAnotherCalendar === null && in_array(OwnedFields::propertyFor($field), ['BDAY', 'X-ABDATE'], true)) {
            $calendarDate = $this->calendarDateOnTheCard($field, $written);
        }

        try {
            DB::transaction(function () use ($contact, $field, $held, $onTheCard, $written, $repeater, $calendarDate): void {
                $row = $held?->field_value_row_id === null
                    ? null
                    : FieldValueRow::query()->find($held->field_value_row_id);

                if ($held === null && $repeater !== null) {
                    $row = new CreateFieldValueRow(user: $this->user, valuable: $contact, field: $repeater)->execute();
                }

                $label = $this->labelOf($field, $onTheCard);

                new SetFieldValue(
                    user: $this->user,
                    valuable: $contact,
                    field: $field,
                    row: $row,
                    value: $written['value'],
                    valueListItem: $label['item'],
                    labelWording: $label['wording'],
                    yearIsUnknown: $written['yearIsUnknown'],
                    calendarDate: $calendarDate,
                )->execute();
            });
        } catch (InvalidArgumentException|TooManyRepetitions) {
            return;
        }
    }

    /**
     * The value in another calendar a date from the card would replace: the one paired with the
     * line, or, for a field holding one value, the one the card could not carry since it has no
     * Gregorian equivalent and the matching therefore took for an empty field.
     */
    private function heldInAnotherCalendar(Contact $contact, Field $field, ?FieldValue $held): ?FieldValue
    {
        if ($held !== null) {
            return $held->calendar_system->isGregorian() ? null : $held;
        }

        if ($field->parent_field_id !== null) {
            return null;
        }

        $current = $contact->fieldValues()
            ->attached()
            ->where('field_id', $field->id)
            ->whereNull('field_value_row_id')
            ->first();

        return $current === null || $current->calendar_system->isGregorian() ? null : $current;
    }

    /**
     * The date Monica's own property gives for a field, when its Gregorian equivalent is the date
     * the card carries. Each one is used once.
     *
     * @param  array{value: string|null, yearIsUnknown: bool}  $written
     */
    private function calendarDateOnTheCard(Field $field, array $written): ?CalendarDate
    {
        if ($written['yearIsUnknown']) {
            return null;
        }

        foreach ($this->calendarDatesOnTheCard[$field->key] ?? [] as $index => $date) {
            if ($date->toGregorian()?->toDateString() === $written['value']) {
                array_splice($this->calendarDatesOnTheCard[$field->key], $index, 1);

                return $date;
            }
        }

        return null;
    }

    /**
     * A date in another calendar that has no Gregorian equivalent, such as a lunar birthday whose
     * year is unknown, reaches a card only through Monica's own property. It fills its field when
     * that field is empty, and never replaces what the contact already holds. A date with a
     * Gregorian equivalent travels in `BDAY` or `X-ABDATE` too, so a device that removed that line
     * removed the date, whatever Monica's own property still says.
     */
    private function restoreTheCalendarDates(Contact $contact): void
    {
        $owned = new OwnedFields($contact);
        $fields = collect([...$owned->for('BDAY'), ...$owned->for('X-ABDATE')])
            ->filter(fn (Field $field): bool => ! $field->holdsSensitiveValues() || $this->reachesSensitiveFields)
            ->keyBy('key');

        foreach ($this->calendarDatesOnTheCard as $key => $dates) {
            $field = $fields->get($key);

            $withoutGregorianEquivalent = array_values(array_filter($dates, fn (CalendarDate $date): bool => $date->toGregorian() === null));

            if ($field === null || $withoutGregorianEquivalent === []) {
                continue;
            }

            if ($field->parent_field_id !== null) {
                // A device sends back the same extension lines without row identifiers.
                if ($this->contact === null) {
                    foreach ($withoutGregorianEquivalent as $date) {
                        $this->restoreCalendarDate($contact, $field, $date);
                    }
                }

                continue;
            }

            if (! $contact->fieldValues()->attached()->where('field_id', $field->id)->exists()) {
                $this->restoreCalendarDate($contact, $field, $withoutGregorianEquivalent[0]);
            }
        }
    }

    private function restoreCalendarDate(Contact $contact, Field $field, CalendarDate $date): void
    {
        try {
            DB::transaction(function () use ($contact, $field, $date): void {
                $row = $field->parent_field_id === null
                    ? null
                    : new CreateFieldValueRow(user: $this->user, valuable: $contact, field: $field->parent)->execute();

                new SetFieldValue(
                    user: $this->user,
                    valuable: $contact,
                    field: $field,
                    row: $row,
                    calendarDate: $date,
                )->execute();
            });
        } catch (InvalidArgumentException|TooManyRepetitions) {
            return;
        }
    }

    /**
     * Monica's own property, read per field: the calendar, the year (empty when unknown), the
     * month, whether it is the leap month, and the day. A line naming no known calendar or no
     * existing date is left out.
     *
     * @return array<string, list<CalendarDate>>
     */
    private function calendarDatesOn(VCardReader $reader): array
    {
        $dates = [];

        foreach ($reader->propertiesOf(VCardFieldMatching::CALENDAR_DATE) as $line) {
            $parameter = $line->parameters()['X-MONICA-FIELD'] ?? null;
            $key = $parameter instanceof Parameter ? (string) $parameter->getValue() : '';
            $parts = $line->getParts();
            $calendar = CalendarSystemEnum::tryFrom((string) ($parts[0] ?? ''));

            if ($key === '' || $calendar === null || $calendar->isGregorian() || count($parts) !== 5 || ! in_array($parts[3], ['0', '1'], true)) {
                continue;
            }

            $date = new CalendarDate(
                calendar: $calendar,
                year: $parts[1] === '' ? null : (int) $parts[1],
                month: $parts[2] === '' ? null : (int) $parts[2],
                day: $parts[4] === '' ? null : (int) $parts[4],
                isLeapMonth: $parts[3] === '1',
            );

            if (! $date->isValid()) {
                continue;
            }

            $dates[$key][] = $date;
        }

        return $dates;
    }

    private function writeTheCategories(VCardReader $reader, Contact $contact): void
    {
        $field = new OwnedFields($contact)->categoryFields()[0] ?? null;

        if ($field === null || ($field->holdsSensitiveValues() && ! $this->reachesSensitiveFields)) {
            return;
        }

        $held = $this->valuesOf($contact, $field)->first();
        $heldIds = array_map(intval(...), $held->value_list_item_ids ?? []);

        $wordings = collect($reader->propertiesOf('CATEGORIES'))
            ->flatMap(fn (Property $categories): array => $categories->getParts())
            ->map(fn (mixed $wording): string => mb_trim((string) $wording))
            ->filter(fn (string $wording): bool => $wording !== '');

        $chosen = [];

        foreach ($wordings as $wording) {
            try {
                $item = new FindOrCreateValueListItem(
                    user: $this->user,
                    valueList: $field->valueList,
                    wording: $wording,
                    heldItemIds: $heldIds,
                )->execute();
            } catch (AuthorizationException|ValueListItemIsStopped) {
                continue;
            }

            $chosen[$item->id] = $item;
        }

        if ($chosen === []) {
            $this->removeTheValue($held);

            return;
        }

        new SetFieldValue(
            user: $this->user,
            valuable: $contact,
            field: $field,
            valueListItems: collect($chosen)->sortBy('position')->values()->all(),
        )->execute();
    }

    private function removeTheValue(?FieldValue $held): void
    {
        if ($held === null) {
            return;
        }

        $row = $held->row;

        new DestroyFieldValue(user: $this->user, fieldValue: $held)->execute();

        if ($row === null || $row->values()->exists()) {
            return;
        }

        try {
            new DestroyFieldValueRow(user: $this->user, row: $row, writesToTheJournal: false)->execute();
        } catch (NotEnoughRepetitions) {
            return;
        }
    }

    /**
     * Which of the field's labels the card is naming. The wording a device wrote wins over the
     * standard type, because an account that renamed a label meant that wording. Nothing is ever
     * added to the list: the account owns it, and a synchronising device may not write to it. The
     * one exception is a category, which a device may add, as `writeTheCategories()` does.
     */
    /** @return array{item: ?ValueListItem, wording: ?string} */
    private function labelOf(Field $field, Property $onTheCard): array
    {
        if (! $field->type->usesALabelList() || $field->value_list_id === null) {
            return ['item' => null, 'wording' => null];
        }

        $offered = ValueListItem::query()
            ->where('value_list_id', $field->value_list_id)
            ->get();

        $wording = $this->wordingBeside($onTheCard);

        if ($wording !== null && $wording !== '') {
            $found = $offered->first(fn (ValueListItem $item): bool => mb_strtolower($item->label) === mb_strtolower($wording));

            if ($found instanceof ValueListItem) {
                return ['item' => $found, 'wording' => null];
            }
        }

        foreach ($this->typesOn($onTheCard) as $type) {
            $key = $type === 'cell' ? 'mobile' : $type;
            $found = $offered->first(fn (ValueListItem $item): bool => $item->key === $key);

            if ($found instanceof ValueListItem && ! $found->takesATypedWording()) {
                return ['item' => $found, 'wording' => null];
            }
        }

        if ($wording === null || $wording === '') {
            return ['item' => null, 'wording' => null];
        }

        $open = $offered->first(fn (ValueListItem $item): bool => $item->takesATypedWording());

        return $open instanceof ValueListItem
            ? ['item' => $open, 'wording' => $wording]
            : ['item' => null, 'wording' => null];
    }

    private function wordingBeside(Property $onTheCard): ?string
    {
        $group = mb_strtolower((string) $onTheCard->group);

        if ($group === '') {
            return null;
        }

        $card = $onTheCard->parent;

        if (! $card instanceof Component) {
            return null;
        }

        foreach ($card->children() as $child) {
            if ($child instanceof Property && mb_strtolower($child->name) === 'x-ablabel' && mb_strtolower((string) $child->group) === $group) {
                return mb_trim((string) $child->getValue());
            }
        }

        return null;
    }

    /** @return array<int, string> */
    private function typesOn(Property $onTheCard): array
    {
        $types = $onTheCard['TYPE'];

        if (! $types instanceof Parameter) {
            return [];
        }

        return array_map(mb_strtolower(...), $types->getParts());
    }

    /** @return array{value: mixed, yearIsUnknown: bool} */
    private function valueOf(Field $field, Property $onTheCard): array
    {
        return match (OwnedFields::propertyFor($field)) {
            'ADR' => ['value' => $this->address($onTheCard), 'yearIsUnknown' => false],
            'BDAY', 'X-ABDATE' => $this->date($onTheCard),
            default => ['value' => $this->text($onTheCard), 'yearIsUnknown' => false],
        };
    }

    /** @return array<string, string>|null */
    private function address(Property $onTheCard): ?array
    {
        $parts = $onTheCard->getParts();
        $address = [];

        foreach (FieldValue::ADDRESS_PARTS as $index => $key) {
            $address[$key] = trim((string) ($parts[$index] ?? ''));
        }

        return implode('', $address) === '' ? null : $address;
    }

    /** @return array{value: string|null, yearIsUnknown: bool} */
    private function date(Property $onTheCard): array
    {
        $date = preg_replace('/^([0-9-]+)T\d{2}[0-9:.,+-]*Z?$/i', '$1', mb_trim((string) $onTheCard->getValue()));
        $written = preg_replace('/[^0-9-]/', '', (string) $date);

        if (preg_match('/^--(\d{2})-?(\d{2})$/', (string) $written, $yearless) === 1) {
            return [
                'value' => FieldValue::PLACEHOLDER_YEAR.'-'.$yearless[1].'-'.$yearless[2],
                'yearIsUnknown' => true,
            ];
        }

        if (preg_match('/^(\d{4})-?(\d{2})-?(\d{2})$/', (string) $written, $full) === 1) {
            return [
                'value' => $full[1].'-'.$full[2].'-'.$full[3],
                'yearIsUnknown' => false,
            ];
        }

        return ['value' => null, 'yearIsUnknown' => false];
    }

    private function text(Property $onTheCard): ?string
    {
        $value = mb_trim((string) $onTheCard->getValue());

        foreach (['tel:', 'mailto:'] as $scheme) {
            if (str_starts_with(mb_strtolower($value), $scheme)) {
                $value = mb_substr($value, mb_strlen($scheme));
            }
        }

        return $value === '' ? null : $value;
    }

    private function writeThePhoto(VCardReader $reader, Contact $contact): void
    {
        if (! FlagState::isOn('file-upload', $this->user->account)) {
            return;
        }

        $sent = $reader->photo();
        $avatar = $contact->avatar;

        if ($sent === null) {
            if ($avatar !== null) {
                new DestroyContactAvatar(user: $this->user, vault: $this->vault, contact: $contact)->execute();
            }

            return;
        }

        if ($avatar !== null && $avatar->disk()->exists($avatar->path) && $avatar->disk()->get($avatar->path) === $sent) {
            return;
        }

        $path = tempnam(sys_get_temp_dir(), 'dav-photo-');

        if ($path === false) {
            return;
        }

        try {
            file_put_contents($path, $sent);

            new UpdateContactAvatar(
                user: $this->user,
                vault: $this->vault,
                contact: $contact,
                upload: new UploadedFile($path, Str::uuid()->toString(), mime_content_type($path) ?: null, test: true),
            )->execute();
        } catch (InvalidArgumentException|ImageException $exception) {
            Log::warning('Left out the photo a vCard sent that could not be read.', [
                'contact' => $contact->id,
                'exception' => $exception->getMessage(),
            ]);
        } finally {
            @unlink($path);
        }
    }

    /** @param  list<Property>  $deletedLines */
    private function keepTheCard(Contact $contact, VCardReader $reader, array $deletedLines): void
    {
        $card = $reader->document();

        foreach ($deletedLines as $line) {
            $card->remove($line);
        }

        $values = $contact->fieldValues()
            ->attached()
            ->orderByRaw('field_value_row_id is null desc')
            ->orderBy('field_value_row_id')
            ->get();

        $contact->dav_uri = $this->davUri ?? $contact->dav_uri;
        $contact->vcard = new VCardMerger()->forKeeping($card);
        $contact->vcard_owned_values = new VCardFieldMatching($contact, $this->reachesSensitiveFields)->heldSnapshots($values);
        $contact->vcard_uid = $this->identifierOfTheCard();

        if ($this->davUri === null && $this->contact === null) {
            $contact->vcard = $this->withoutTheIdentifier($contact->vcard);
        }

        $contact->save();
    }

    private function identifierOfTheCard(): ?string
    {
        $uid = mb_trim((string) new VCardReader($this->card)->first('UID')?->getValue());

        return $uid === '' || mb_strlen($uid) > 64 ? null : $uid;
    }

    private function withoutTheIdentifier(string $card): string
    {
        $document = Reader::read($card, Reader::OPTION_FORGIVING);
        $document->remove('UID');

        return $document->serialize();
    }

    /** @return Collection<int, FieldValue> */
    private function valuesOf(Contact $contact, Field $field): Collection
    {
        return $contact->fieldValues()
            ->attached()
            ->where('field_id', $field->id)
            ->orderByRaw('field_value_row_id is null desc')
            ->orderBy('field_value_row_id')
            ->get()
            ->values();
    }
}
