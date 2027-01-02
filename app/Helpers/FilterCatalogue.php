<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\FieldTypeEnum;
use App\Enums\FilterCriterionEnum;
use App\Enums\FilterOperatorEnum;
use App\Enums\RelationshipStatusEnum;
use App\Enums\RelationTargetEnum;
use App\Enums\VersionStatusEnum;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\Field;
use App\Models\Group;
use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use App\Models\RelationshipType;
use App\Models\Template;
use App\Models\ValueListItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * What a condition can ask about within a scope: the criteria and their comparisons, every field
 * of the scope's templates named once by its identity, whether only an older version still holds
 * it, and the records a value is chosen from. Drafts are never listed, and a sensitive field is
 * left out for a caller who may not reach it.
 *
 * @phpstan-type CatalogueField array{identity: array{section: string, parent: string|null, key: string, type: string}, label: string, section: string, parent_label: string|null, templates: array<int, string>, historical_only: bool, repeatable: bool, value_list: int|null, operators: list<array{id: string, label: string, value: string}>, records: list<array{id: string, name: string}>|null, records_url?: string}
 */
class FilterCatalogue
{
    public const int MAXIMUM_RECORDS = 500;

    /** @var Collection<int, CatalogueField>|null */
    private ?Collection $fields = null;

    public function __construct(
        private readonly FilterScope $scope,
        private readonly bool $includeRecordSamples = true,
    ) {}

    /**
     * @return array{
     *     criteria: list<array{id: string, label: string, operators: list<array{id: string, label: string, value: string}>}>,
     *     fields: list<CatalogueField>,
     *     value_kinds: array<string, mixed>,
     *     domains: array<string, mixed>
     * }
     */
    public function toArray(): array
    {
        return [
            'criteria' => $this->criteria(),
            'fields' => $this->fields()->all(),
            'value_kinds' => [
                'duration' => ['amount' => 'integer from 1 to '.FilterDefinition::MAXIMUM_DURATION, 'unit' => FilterDates::UNITS],
                'date' => 'YYYY-MM-DD',
                'month' => 'integer from 1 to 12',
                'address_parts' => FieldValueFormatter::addressPartNames(),
            ],
            'domains' => [
                'templates' => $this->scope->templatesOfKind()
                    ->map(fn (Template $template): array => ['id' => $template->uuid, 'name' => $template->name])
                    ->values()
                    ->all(),
                'value_lists' => $this->valueLists(),
                'groups' => FlagState::isOn('groups', $this->scope->vault->account)
                    ? Group::query()->where('vault_id', $this->scope->vault->id)->orderBy('name')->get(['uuid', 'name'])
                        ->map(fn (Group $group): array => ['id' => $group->uuid, 'name' => $group->name])->all()
                    : [],
                'categories' => new ContactCategoryCriterion()->items($this->scope)->orderBy('position')->get()
                    ->map(fn (ValueListItem $item): array => ['id' => $item->id, 'name' => $item->label])->all(),
                'relationship_types' => RelationshipType::query()->where('account_id', $this->scope->vault->account_id)->orderBy('position')->get()
                    ->map(fn (RelationshipType $type): array => ['id' => $type->uuid, 'name' => $type->name, 'symmetric' => $type->is_symmetric])->all(),
                'life_event_types' => LifeEventType::query()->where('account_id', $this->scope->vault->account_id)->orderBy('position')->get()
                    ->map(fn (LifeEventType $type): array => ['id' => $type->uuid, 'name' => $type->name])->all(),
                'life_event_categories' => LifeEventCategory::query()->where('account_id', $this->scope->vault->account_id)->orderBy('position')->get()
                    ->map(fn (LifeEventCategory $category): array => ['id' => $category->uuid, 'name' => $category->name])->all(),
                'contacts' => ! $this->includeRecordSamples ? [] : Contact::query()->where('vault_id', $this->scope->vault->id)->where('is_archived', false)
                    ->orderBy('sort_key')->limit(self::MAXIMUM_RECORDS)->get()
                    ->map(fn (Contact $contact): array => ['id' => $contact->uuid, 'name' => $contact->name])->all(),
                'relationship_statuses' => [
                    ['id' => RelationshipStatusEnum::Current->value, 'name' => __('Current')],
                    ['id' => RelationshipStatusEnum::Ended->value, 'name' => __('Ended')],
                ],
            ],
        ];
    }

    /** @return list<array{id: string, label: string, operators: list<array{id: string, label: string, value: string}>}> */
    public function criteria(): array
    {
        $definition = new FilterDefinition(tree: [], scope: $this->scope);
        $criteria = [];

        foreach (FilterCriterionEnum::cases() as $criterion) {
            $implementation = $definition->criterion($criterion);

            if ($implementation === null) {
                continue;
            }

            $condition = new FilterCondition(criterion: $criterion, operator: null, value: null, fields: [], parameters: [], path: []);
            $operators = $criterion === FilterCriterionEnum::Field ? [] : $implementation->operators($condition, $this->scope);

            $criteria[] = [
                'id' => $criterion->value,
                'label' => __($criterion->label()),
                'operators' => array_map(fn (FilterOperatorEnum $operator): array => [
                    'id' => $operator->value,
                    'label' => __($operator->label()),
                    'value' => $implementation->valueKind($condition, $operator, $this->scope)->value,
                ], $operators),
            ];
        }

        return $criteria;
    }

    /**
     * Every filterable field of the scope, once per identity. The label is the one of the latest
     * version holding it.
     *
     * @return Collection<int, CatalogueField>
     */
    public function fields(): Collection
    {
        return $this->fields ??= $this->discoverFields();
    }

    /** @return Collection<int, CatalogueField> */
    private function discoverFields(): Collection
    {
        $placements = DB::table('fields')
            ->join('section_versions', 'section_versions.id', '=', 'fields.section_version_id')
            ->join('sections', 'sections.id', '=', 'section_versions.section_id')
            ->join('structure_version_sections', 'structure_version_sections.section_version_id', '=', 'fields.section_version_id')
            ->join('structure_versions', 'structure_versions.id', '=', 'structure_version_sections.structure_version_id')
            ->where('fields.account_id', $this->scope->vault->account_id)
            ->whereIn('structure_versions.id', $this->scope->structureVersionIds())
            ->get([
                'fields.id as field_id',
                'structure_versions.structure_id',
                'structure_versions.status',
                'structure_versions.id as version_id',
            ]);

        $fields = Field::query()
            ->whereIn('id', $placements->pluck('field_id')->unique()->all())
            ->with(['sectionVersion.section', 'parent'])
            ->get()
            ->keyBy('id');

        $templatesByStructure = $this->scope->templates()
            ->mapWithKeys(fn (Template $template): array => [$template->structure->id => $template->uuid]);

        return $placements
            ->filter(fn (object $placement): bool => $fields->has($placement->field_id))
            ->groupBy(fn (object $placement): string => FieldIdentity::of($fields[$placement->field_id])->name())
            ->map(function (Collection $placements) use ($fields, $templatesByStructure): ?array {
                $latest = $fields[$placements->sortByDesc('version_id')->first()->field_id];
                $all = $placements->pluck('field_id')->unique()->map(fn (mixed $id): Field => $fields[$id]);

                if (! TemplateFieldCriterion::isFilterable($latest->type)) {
                    return null;
                }

                if (! $this->scope->reachesSensitiveFields && $all->contains(fn (Field $field): bool => $field->holdsSensitiveValues())) {
                    return null;
                }

                return [
                    'identity' => FieldIdentity::of($latest)->toArray(),
                    'label' => $latest->label,
                    'section' => $latest->sectionVersion->section->name,
                    'parent_label' => $latest->parent?->label,
                    'templates' => $placements->pluck('structure_id')->unique()
                        ->map(fn (mixed $id): ?string => $templatesByStructure[$id] ?? null)
                        ->filter()->values()->all(),
                    'historical_only' => ! $placements->contains(fn (object $placement): bool => $placement->status === VersionStatusEnum::Published->value),
                    'repeatable' => $latest->parent !== null && $latest->parent->is_repeatable,
                    'value_list' => $latest->value_list_id,
                    'operators' => $this->fieldOperators($latest),
                    'records' => $this->includeRecordSamples && $latest->type === FieldTypeEnum::Relation ? $this->records($latest) : null,
                    ...(! $this->includeRecordSamples && $latest->type === FieldTypeEnum::Relation
                        ? ['records_url' => route('fields.choices.index', ['vault' => $this->scope->vault, 'field' => $latest])]
                        : []),
                ];
            })
            ->filter()
            ->sortBy(fn (array $field): string => "{$field['section']} {$field['label']}")
            ->values();
    }

    /** @return list<array{id: string, label: string, value: string}> */
    private function fieldOperators(Field $field): array
    {
        $criterion = new TemplateFieldCriterion;
        $condition = new FilterCondition(
            criterion: FilterCriterionEnum::Field,
            operator: null,
            value: null,
            fields: [FieldIdentity::of($field)],
            parameters: [],
            path: [],
        );

        return array_map(fn (FilterOperatorEnum $operator): array => [
            'id' => $operator->value,
            'label' => __($operator->label()),
            'value' => $criterion->valueKind($condition, $operator, $this->scope)->value,
        ], TemplateFieldCriterion::operatorsFor($field->type));
    }

    /**
     * What a relation field can point at in this vault, by name, at most a few hundred.
     *
     * @return list<array{id: string, name: string}>
     */
    private function records(Field $field): array
    {
        if ($field->relation_target === RelationTargetEnum::Entity) {
            return Entity::query()
                ->where('vault_id', $this->scope->vault->id)
                ->when($field->relation_entity_type_id !== null, fn ($query) => $query->where('entity_type_id', $field->relation_entity_type_id))
                ->orderBy('name')
                ->limit(self::MAXIMUM_RECORDS)
                ->get(['uuid', 'name'])
                ->map(fn (Entity $entity): array => ['id' => $entity->uuid, 'name' => (string) $entity->name])
                ->all();
        }

        return Contact::query()
            ->where('vault_id', $this->scope->vault->id)
            ->where('is_archived', false)
            ->orderBy('sort_key')
            ->limit(self::MAXIMUM_RECORDS)
            ->get()
            ->map(fn (Contact $contact): array => ['id' => $contact->uuid, 'name' => $contact->name])
            ->all();
    }

    /** @return array<int, list<array{id: int, name: string}>> */
    private function valueLists(): array
    {
        $listIds = $this->fields()->pluck('value_list')->filter()->unique()->all();

        return ValueListItem::query()
            ->whereIn('value_list_id', $listIds)
            ->orderBy('position')
            ->get()
            ->groupBy('value_list_id')
            ->map(fn (Collection $items): array => $items
                ->map(fn (ValueListItem $item): array => ['id' => $item->id, 'name' => $item->label])
                ->values()
                ->all())
            ->all();
    }
}
