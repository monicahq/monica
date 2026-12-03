<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Helpers\FieldValueFormatter;
use App\Helpers\FieldValueInput;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\StructureVersionPage;
use App\Models\StructureVersionSection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Override;

/** @mixin Contact */
class ContactPagesResource extends JsonResource
{
    private FieldValueFormatter $formatter;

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
        $this->formatter = new FieldValueFormatter($request->user());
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
                ->filter(fn (Field $field): bool => $field->type->storesValue())
                ->map(fn (Field $field): array => $this->field($field, $this->values->get($field->id)))
                ->values()
                ->all(),
        ];
    }

    /** @return array<string, mixed> */
    private function field(Field $field, ?FieldValue $value): array
    {
        $isHidden = $field->is_sensitive && ! $this->reachesSensitiveFields;
        $shown = $isHidden ? null : $value;

        return [
            'id' => (string) $field->id,
            'key' => $field->key,
            'label' => $field->label,
            'type' => $field->type->value,
            'is_required' => $field->is_required,
            'is_sensitive' => $field->is_sensitive,
            'is_hidden' => $isHidden,
            'value' => $shown === null ? null : $this->formatter->format($shown),
            'input' => $shown === null ? null : FieldValueInput::of($shown),
            'file' => $this->file($shown),
            'rows' => $field->type->isRepeater() && ! $isHidden ? $this->rowsOf($field) : null,
        ];
    }

    /** @return array{id: string, name: string, url: string}|null */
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
        ];
    }

    /** @return list<array{id: int, position: int, fields: list<array<string, mixed>>}> */
    private function rowsOf(Field $repeater): array
    {
        $children = $repeater->children->filter(fn (Field $child): bool => $child->type->storesValue());

        return $this->rows->get($repeater->id, collect())
            ->map(fn (FieldValueRow $row): array => [
                'id' => $row->id,
                'position' => $row->position,
                'fields' => $children
                    ->map(fn (Field $child): array => $this->field($child, $this->rowValues->get($row->id)?->get($child->id)))
                    ->values()
                    ->all(),
            ])
            ->values()
            ->all();
    }
}
