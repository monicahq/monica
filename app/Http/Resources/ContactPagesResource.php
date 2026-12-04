<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Resources;

use App\Enums\FieldTypeEnum;
use App\Helpers\FieldValueFormatter;
use App\Helpers\FieldValueInput;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\Reminder;
use App\Models\StructureVersionPage;
use App\Models\StructureVersionSection;
use App\Models\User;
use App\Models\ValueListItem;
use App\ViewModels\Vaults\FieldReminderBlock;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Override;

/** @mixin Contact */
class ContactPagesResource extends JsonResource
{
    private FieldValueFormatter $formatter;

    private ?User $user;

    /** @var Collection<int, Reminder> */
    private Collection $reminders;

    /** @var Collection<int, FieldValue> */
    private Collection $values;

    /** @var Collection<int, Collection<int, FieldValue>> */
    private Collection $rowValues;

    /** @var Collection<int, Collection<int, FieldValueRow>> */
    private Collection $rows;

    public function __construct(
        Contact $resource,
        private readonly bool $reachesSensitiveFields = false,
    ) {
        parent::__construct($resource);
    }

    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $this->user = $request->user();
        $this->formatter = new FieldValueFormatter($this->user);
        $this->loadValues();

        return [
            'type' => 'contact_pages',
            'id' => $this->uuid,
            'attributes' => [
                'structure_version_id' => $this->structure_version_id,
                'pages' => $this->structureVersion->pages
                    ->map(fn (StructureVersionPage $page): array => $this->page($page))
                    ->values()
                    ->all(),
            ],
            'links' => [
                'self' => route('api.v1.contacts.pages.show', [$this->vault, $this->resource]),
                'web' => route('contacts.show', [$this->vault, $this->resource]),
            ],
        ];
    }

    private function loadValues(): void
    {
        $values = $this->resource->fieldValues()
            ->attached()
            ->with(['field', 'valueListItem', 'file.vault', 'relatedContact.vault', 'relatedEntity.vault', 'relatedEntity.entityType'])
            ->get();

        $this->loadChosenItems($values);

        $this->values = $values->whereNull('field_value_row_id')->keyBy('field_id');

        $this->rowValues = $values
            ->whereNotNull('field_value_row_id')
            ->groupBy('field_value_row_id')
            ->map(fn (Collection $row): Collection => $row->keyBy('field_id'));

        $this->rows = $this->resource->fieldValueRows()
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->groupBy('field_id');

        // The reminder each date drives, as the contact page finds it: an active one before one switched off.
        $this->reminders = $this->resource->reminders()
            ->whereNotNull('field_id')
            ->orderBy('is_active')
            ->orderBy('id')
            ->get()
            ->keyBy('field_id')
            ->toBase();
    }

    /**
     * Loads the items every multiple choice picked in one query, in the order of their list, so
     * neither the wording nor the labels ask again per value.
     *
     * @param  Collection<int, FieldValue>  $values
     */
    private function loadChosenItems(Collection $values): void
    {
        $ids = $values->flatMap(fn (FieldValue $value): array => $value->value_list_item_ids ?? [])->unique()->values();

        if ($ids->isEmpty()) {
            return;
        }

        $items = ValueListItem::query()->whereIn('id', $ids)->orderBy('position')->get();

        foreach ($values as $value) {
            if ($value->value_list_item_ids !== null) {
                $value->setRelation('chosenItems', $items->whereIn('id', $value->value_list_item_ids)->values());
            }
        }
    }

    /** @return array<string, mixed> */
    private function page(StructureVersionPage $page): array
    {
        return [
            'id' => $page->uuid,
            'key' => $page->key,
            'label' => $page->label,
            'position' => $page->position,
            'sections' => $this->structureVersion->assembly
                ->where('structure_version_page_id', $page->id)
                ->map(fn (StructureVersionSection $section): array => $this->section($section))
                ->values()
                ->all(),
        ];
    }

    /** @return array<string, mixed> */
    private function section(StructureVersionSection $section): array
    {
        return [
            'id' => (string) $section->id,
            'title' => $section->title_override ?? $section->sectionVersion->section->name,
            'position' => $section->position,
            'fields' => $section->sectionVersion->fields
                ->whereNull('parent_field_id')
                ->map(fn (Field $field): array => $this->field($field, $this->values->get($field->id), inARow: false))
                ->values()
                ->all(),
        ];
    }

    /**
     * One field. A divider, a heading and a help hold no value: they are listed in their place with
     * stores_value false, so a client can draw them or skip them.
     *
     * @return array<string, mixed>
     */
    private function field(Field $field, ?FieldValue $value, bool $inARow): array
    {
        $isHidden = $field->is_sensitive && ! $this->reachesSensitiveFields;
        $storesValue = $field->type->storesValue();
        $shown = $isHidden || ! $storesValue ? null : $value;
        $labelled = $shown !== null && $field->type->usesALabelList() ? $this->formatter->labelledParts($shown) : null;

        return [
            'id' => (string) $field->id,
            'key' => $field->key,
            'label' => $field->label,
            'type' => $field->type->value,
            'is_required' => $field->is_required,
            'is_sensitive' => $field->is_sensitive,
            'is_hidden' => $isHidden,
            'stores_value' => $storesValue,
            'help_text' => $field->help_text,
            'value' => $shown === null ? null : $this->formatter->format($shown),
            'value_label' => $labelled['label'] ?? null,
            'unlabelled_value' => $labelled['value'] ?? null,
            'input' => $shown === null ? null : FieldValueInput::of($shown),
            'choices' => $this->choices($shown),
            'address_lines' => $this->addressLines($shown),
            'reminder' => $isHidden || $inARow ? null : $this->reminder($field),
            'record' => $this->record($shown),
            'file' => $this->file($shown),
            'rows' => $field->type->isRepeater() && ! $isHidden ? $this->rowsOf($field) : null,
        ];
    }

    /** @return list<string>|null */
    private function choices(?FieldValue $value): ?array
    {
        if ($value === null || $value->field->type !== FieldTypeEnum::Multiselect || ! $value->relationLoaded('chosenItems')) {
            return null;
        }

        /** @var Collection<int, ValueListItem> $items */
        $items = $value->getRelation('chosenItems');

        return $items->isEmpty() ? null : $items->map(fn (ValueListItem $item): string => $item->label)->values()->all();
    }

    /** @return list<string>|null */
    private function addressLines(?FieldValue $value): ?array
    {
        if ($value === null || $value->field->type !== FieldTypeEnum::Address) {
            return null;
        }

        $lines = FieldValueFormatter::addressLines($value->value_json, (int) $value->account_id);

        return $lines === [] ? null : $lines;
    }

    /** What the reminder following a date does, in the words of the contact page, or null. */
    private function reminder(Field $field): ?string
    {
        if (! $field->type->canDriveAReminder() || ! $this->user instanceof User) {
            return null;
        }

        return new FieldReminderBlock(
            user: $this->user,
            record: $this->resource,
            field: $field,
            reminder: $this->reminders->get($field->id),
        )->mark();
    }

    /** @return array{type: string, id: string, name: string, initials: string|null, avatar_colour: string|null, is_partial: bool|null, entity_type: string|null}|null */
    private function record(?FieldValue $value): ?array
    {
        if ($value === null || ! $value->field->type->isRelation()) {
            return null;
        }

        $contact = $value->relatedContact;

        if ($contact !== null) {
            return [
                'type' => 'contact',
                'id' => $contact->uuid,
                'name' => $contact->name,
                'initials' => $contact->initials,
                'avatar_colour' => $contact->avatar_colour,
                'is_partial' => $contact->is_partial,
                'entity_type' => null,
            ];
        }

        $entity = $value->relatedEntity;

        if ($entity === null) {
            return null;
        }

        return [
            'type' => 'entity',
            'id' => $entity->uuid,
            'name' => $entity->name,
            'initials' => null,
            'avatar_colour' => null,
            'is_partial' => null,
            'entity_type' => $entity->entityType->name_singular,
        ];
    }

    /** @return array{id: string, name: string, url: string, mime_type: string, size: int, content: string}|null */
    private function file(?FieldValue $value): ?array
    {
        $file = $value?->file;

        if ($file === null || ! $value->field->type->holdsAFile()) {
            return null;
        }

        return [
            'id' => $file->uuid,
            'name' => $file->original_name,
            'url' => route('files.show', ['vault' => $file->vault, 'file' => $file]),
            'mime_type' => $file->mime_type,
            'size' => $file->size_in_bytes,
            'content' => route('api.v1.contacts.files.content.show', [$this->vault, $this->resource, $file->uuid]),
        ];
    }

    /** @return list<array{id: int, position: int, fields: list<array<string, mixed>>}> */
    private function rowsOf(Field $repeater): array
    {
        $children = $repeater->children;

        return $this->rows->get($repeater->id, collect())
            ->map(fn (FieldValueRow $row): array => [
                'id' => $row->id,
                'position' => $row->position,
                'fields' => $children
                    ->map(fn (Field $child): array => $this->field($child, $this->rowValues->get($row->id)?->get($child->id), inARow: true))
                    ->values()
                    ->all(),
            ])
            ->values()
            ->all();
    }
}
