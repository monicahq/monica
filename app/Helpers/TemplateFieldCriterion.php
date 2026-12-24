<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Contracts\FilterCriterion;
use App\Enums\FieldTypeEnum;
use App\Enums\FilterOperatorEnum;
use App\Enums\FilterValueEnum;
use App\Enums\RelationTargetEnum;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\ValueListItem;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\Builder as QueryBuilder;

/**
 * A field of a template, named by its identity and resolved in every version contacts stand on.
 * A contact whose version lacks the field does not have it; one whose value is empty has it
 * without a value. A comparison meets only a value that is there, a negative one needs a value
 * and none matching, and a condition naming several fields holds when one of them does.
 */
class TemplateFieldCriterion implements FilterCriterion
{
    /** @var list<FilterOperatorEnum> */
    public const array PRESENCE_OPERATORS = [
        FilterOperatorEnum::IsEmpty,
        FilterOperatorEnum::IsNotEmpty,
        FilterOperatorEnum::ExistsInTemplate,
        FilterOperatorEnum::DoesNotExistInTemplate,
        FilterOperatorEnum::HasNoKnownValue,
    ];

    /** @var list<FilterOperatorEnum> */
    private const array TEXT_OPERATORS = [
        FilterOperatorEnum::Is,
        FilterOperatorEnum::IsNot,
        FilterOperatorEnum::Contains,
        FilterOperatorEnum::DoesNotContain,
        FilterOperatorEnum::StartsWith,
        FilterOperatorEnum::EndsWith,
    ];

    /** @var list<FilterOperatorEnum> */
    private const array ITEM_OPERATORS = [
        FilterOperatorEnum::Is,
        FilterOperatorEnum::IsNot,
        FilterOperatorEnum::IsAnyOf,
        FilterOperatorEnum::IsNoneOf,
        FilterOperatorEnum::ContainsAny,
        FilterOperatorEnum::ContainsAll,
        FilterOperatorEnum::ContainsNone,
    ];

    /** @var array<string, array{fields: Collection<int, Field>, versionIds: list<int>}> */
    private array $resolved = [];

    /** @return list<FilterOperatorEnum> */
    public static function operatorsFor(FieldTypeEnum $type): array
    {
        $compared = match ($type) {
            FieldTypeEnum::Text, FieldTypeEnum::Address => self::TEXT_OPERATORS,
            FieldTypeEnum::Email, FieldTypeEnum::Url => [FilterOperatorEnum::Is, FilterOperatorEnum::IsNot, FilterOperatorEnum::Contains, FilterOperatorEnum::DomainIs],
            FieldTypeEnum::Phone => [FilterOperatorEnum::Is, FilterOperatorEnum::IsNot, FilterOperatorEnum::Contains, FilterOperatorEnum::StartsWith],
            FieldTypeEnum::Textarea => [FilterOperatorEnum::Contains, FilterOperatorEnum::DoesNotContain],
            FieldTypeEnum::Number, FieldTypeEnum::Duration => [
                FilterOperatorEnum::Equals, FilterOperatorEnum::DoesNotEqual, FilterOperatorEnum::GreaterThan,
                FilterOperatorEnum::GreaterThanOrEqual, FilterOperatorEnum::LessThan, FilterOperatorEnum::LessThanOrEqual,
                FilterOperatorEnum::Between,
            ],
            FieldTypeEnum::Boolean => [FilterOperatorEnum::IsTrue, FilterOperatorEnum::IsFalse],
            FieldTypeEnum::Select, FieldTypeEnum::Radio => [FilterOperatorEnum::Is, FilterOperatorEnum::IsNot, FilterOperatorEnum::IsAnyOf, FilterOperatorEnum::IsNoneOf],
            FieldTypeEnum::Multiselect => [FilterOperatorEnum::ContainsAny, FilterOperatorEnum::ContainsAll, FilterOperatorEnum::ContainsNone],
            FieldTypeEnum::Date, FieldTypeEnum::RecurringDate => FilterDates::CALENDAR_OPERATORS,
            FieldTypeEnum::Relation => [FilterOperatorEnum::IsLinkedTo, FilterOperatorEnum::IsNotLinkedTo],
            FieldTypeEnum::File, FieldTypeEnum::Image, FieldTypeEnum::Avatar => [FilterOperatorEnum::HasFile, FilterOperatorEnum::HasNoFile],
            default => [],
        };

        return $compared === [] ? [] : [...$compared, ...self::PRESENCE_OPERATORS];
    }

    /** Whether a field of the type can be named by a condition. */
    public static function isFilterable(FieldTypeEnum $type): bool
    {
        return self::operatorsFor($type) !== [];
    }

    /** @return list<FilterOperatorEnum> */
    public function operators(FilterCondition $condition, FilterScope $scope): array
    {
        $types = array_unique(array_map(fn (FieldIdentity $identity): string => $identity->type->value, $condition->fields));

        return count($types) === 1 ? self::operatorsFor($condition->fields[0]->type) : self::PRESENCE_OPERATORS;
    }

    public function valueKind(FilterCondition $condition, FilterOperatorEnum $operator, FilterScope $scope): FilterValueEnum
    {
        if (in_array($operator, self::PRESENCE_OPERATORS, true)) {
            return FilterValueEnum::None;
        }

        return match ($condition->fields[0]->type) {
            FieldTypeEnum::Number, FieldTypeEnum::Duration => $operator === FilterOperatorEnum::Between ? FilterValueEnum::NumberRange : FilterValueEnum::Number,
            FieldTypeEnum::Boolean, FieldTypeEnum::File, FieldTypeEnum::Image, FieldTypeEnum::Avatar => FilterValueEnum::None,
            FieldTypeEnum::Select, FieldTypeEnum::Radio => in_array($operator, [FilterOperatorEnum::Is, FilterOperatorEnum::IsNot], true) ? FilterValueEnum::Item : FilterValueEnum::Items,
            FieldTypeEnum::Multiselect => FilterValueEnum::Items,
            FieldTypeEnum::Date, FieldTypeEnum::RecurringDate => FilterDates::valueKind($operator),
            FieldTypeEnum::Relation => FilterValueEnum::Record,
            default => FilterValueEnum::Text,
        };
    }

    public function incompleteReason(FilterCondition $condition, FilterScope $scope): ?string
    {
        if ($condition->fields === []) {
            return __('Choose a field to start this condition.');
        }

        if ($this->comparesAnAddressPart($condition) && ! is_string($condition->parameters['part'] ?? null)) {
            return __('Choose which part of the address to compare.');
        }

        return null;
    }

    public function readsSensitiveField(FilterCondition $condition, FilterScope $scope): bool
    {
        foreach ($condition->fields as $identity) {
            $fields = $this->resolve($identity, $scope)['fields'];

            if ($fields->contains(fn (Field $field): bool => $field->holdsSensitiveValues())
                || ($fields->isEmpty() && $identity->wasSensitive($scope))) {
                return true;
            }
        }

        return false;
    }

    public function invalidReason(FilterCondition $condition, FilterScope $scope): ?string
    {
        $types = array_unique(array_map(fn (FieldIdentity $identity): string => $identity->type->value, $condition->fields));

        if (count($types) > 1 && ! in_array($condition->operator, self::PRESENCE_OPERATORS, true)) {
            return __('These fields hold different kinds of value, so they cannot share this comparison. Give each its own condition.');
        }

        $fields = new Collection;

        foreach ($condition->fields as $identity) {
            $resolved = $this->resolve($identity, $scope)['fields'];

            if ($resolved->isEmpty()) {
                return __('A field this condition names is no longer in any template this list looks at. Replace it, or remove the condition.');
            }

            $fields = $fields->merge($resolved);
        }

        if ($this->comparesAnAddressPart($condition) && ! in_array($condition->parameters['part'] ?? null, FieldValue::ADDRESS_PARTS, true)) {
            return __('This part of an address does not exist.');
        }

        if ($this->comparesItems($condition)) {
            return $this->itemProblem($condition, $fields);
        }

        if ($condition->fields[0]->type === FieldTypeEnum::Relation && $condition->operator !== null && ! in_array($condition->operator, self::PRESENCE_OPERATORS, true)) {
            return $this->relatedRecordId($condition, $fields, $scope) === null
                ? __('The record this condition is linked to was deleted. Choose another one, or remove the condition.')
                : null;
        }

        return null;
    }

    /** @param  Builder<Contact>  $query */
    public function apply(Builder $query, FilterCondition $condition, FilterScope $scope): void
    {
        $query->where(function (Builder $query) use ($condition, $scope): void {
            foreach ($condition->fields as $identity) {
                $query->orWhere(fn (Builder $one) => $this->applyToField($one, $identity, $condition, $scope));
            }
        });
    }

    /** @return array{fields: Collection<int, Field>, versionIds: list<int>} */
    public function resolve(FieldIdentity $identity, FilterScope $scope): array
    {
        return $this->resolved[$identity->name()] ??= $identity->resolveIn($scope);
    }

    /** @param  Builder<Contact>  $query */
    private function applyToField(Builder $query, FieldIdentity $identity, FilterCondition $condition, FilterScope $scope): void
    {
        ['fields' => $fields, 'versionIds' => $versionIds] = $this->resolve($identity, $scope);
        $fieldIds = $fields->modelKeys();
        $operator = $condition->operator;
        $present = fn (QueryBuilder $value) => $this->holdsAValue($value, $identity->type, $condition);

        if ($operator === FilterOperatorEnum::DoesNotExistInTemplate) {
            $query->whereNotIn('contacts.structure_version_id', $versionIds);

            return;
        }

        if ($operator === FilterOperatorEnum::HasNoKnownValue) {
            $query->where(fn (Builder $query) => $query
                ->whereNotIn('contacts.structure_version_id', $versionIds)
                ->orWhereNotExists($this->values($fieldIds, $present)));

            return;
        }

        $query->whereIn('contacts.structure_version_id', $versionIds);

        match ($operator) {
            FilterOperatorEnum::ExistsInTemplate => null,
            FilterOperatorEnum::IsEmpty, FilterOperatorEnum::HasNoFile => $query->whereNotExists($this->values($fieldIds, $present)),
            FilterOperatorEnum::IsNotEmpty, FilterOperatorEnum::HasFile => $query->whereExists($this->values($fieldIds, $present)),
            FilterOperatorEnum::ContainsAll => $this->applyToEveryItem($query, $fieldIds, (array) $condition->value),
            FilterOperatorEnum::ContainsNone => $query->whereExists($this->values($fieldIds, $present))->whereNotExists($this->values($fieldIds, fn (QueryBuilder $value) => $this->compare($value, $identity, $condition, FilterOperatorEnum::ContainsAny, $fields, $scope))),
            default => $this->applyComparison($query, $fieldIds, $present, $identity, $condition, $fields, $scope),
        };
    }

    /**
     * @param  Builder<Contact>  $query
     * @param  list<int>  $fieldIds
     * @param  Collection<int, Field>  $fields
     */
    private function applyComparison(Builder $query, array $fieldIds, Closure $present, FieldIdentity $identity, FilterCondition $condition, Collection $fields, FilterScope $scope): void
    {
        $operator = $condition->operator;
        $positive = $operator->positive();

        $matching = function (QueryBuilder $value) use ($present, $identity, $condition, $positive, $fields, $scope): void {
            $present($value);
            $this->compare($value, $identity, $condition, $positive, $fields, $scope);
        };

        if (! $operator->isNegative()) {
            $query->whereExists($this->values($fieldIds, $matching));

            return;
        }

        $query->whereExists($this->values($fieldIds, $present))
            ->whereNotExists($this->values($fieldIds, $matching));
    }

    /**
     * @param  Builder<Contact>  $query
     * @param  list<int>  $fieldIds
     * @param  array<int, mixed>  $items
     */
    private function applyToEveryItem(Builder $query, array $fieldIds, array $items): void
    {
        foreach ($items as $item) {
            $query->whereExists($this->values($fieldIds, fn (QueryBuilder $value) => $value->whereJsonContains('field_values.value_list_item_ids', (int) $item)));
        }
    }

    /** @param  Collection<int, Field>  $fields */
    private function compare(QueryBuilder $value, FieldIdentity $identity, FilterCondition $condition, FilterOperatorEnum $operator, Collection $fields, FilterScope $scope): void
    {
        $given = $condition->value;

        match ($identity->type) {
            FieldTypeEnum::Address => FilterText::apply($value, $this->partColumn($value, $condition), $operator, (string) $given),
            FieldTypeEnum::Number, FieldTypeEnum::Duration => $this->compareNumber($value, $operator, $given),
            FieldTypeEnum::Boolean => $value->where('field_values.value_boolean', $operator === FilterOperatorEnum::IsTrue),
            FieldTypeEnum::Select, FieldTypeEnum::Radio => $value->whereIn('field_values.value_list_item_id', array_map(intval(...), (array) $given)),
            FieldTypeEnum::Multiselect => $value->where(function (QueryBuilder $value) use ($given): void {
                foreach ((array) $given as $item) {
                    $value->orWhereJsonContains('field_values.value_list_item_ids', (int) $item);
                }
            }),
            FieldTypeEnum::Date, FieldTypeEnum::RecurringDate => FilterDates::applyToCalendarDate($value, $operator, $given, $scope),
            FieldTypeEnum::Relation => $value->where(
                $this->relationTarget($fields) === RelationTargetEnum::Entity ? 'field_values.related_entity_id' : 'field_values.related_contact_id',
                $this->relatedRecordId($condition, $fields, $scope) ?? 0,
            ),
            default => FilterText::apply($value, $value->getGrammar()->wrap('field_values.value_folded'), $operator, (string) $given),
        };
    }

    private function compareNumber(QueryBuilder $value, FilterOperatorEnum $operator, mixed $given): void
    {
        if ($operator === FilterOperatorEnum::Between) {
            $bounds = array_map(floatval(...), (array) $given);
            sort($bounds);
            $value->whereBetween('field_values.value_number', [$bounds[0] ?? 0, $bounds[1] ?? 0]);

            return;
        }

        $value->where('field_values.value_number', match ($operator) {
            FilterOperatorEnum::GreaterThan => '>',
            FilterOperatorEnum::GreaterThanOrEqual => '>=',
            FilterOperatorEnum::LessThan => '<',
            FilterOperatorEnum::LessThanOrEqual => '<=',
            default => '=',
        }, (float) $given);
    }

    /**
     * What counts as a value for the type: false and zero do, an empty string, an empty choice and
     * an address with nothing in the part compared do not.
     */
    private function holdsAValue(QueryBuilder $value, FieldTypeEnum $type, FilterCondition $condition): void
    {
        match ($type) {
            FieldTypeEnum::Number, FieldTypeEnum::Duration => $value->whereNotNull('field_values.value_number'),
            FieldTypeEnum::Boolean => $value->whereNotNull('field_values.value_boolean'),
            FieldTypeEnum::Date => $value->whereNotNull('field_values.value_date'),
            FieldTypeEnum::RecurringDate => $value->where(fn (QueryBuilder $value) => $value->whereNotNull('field_values.value_date')->orWhereNotNull('field_values.calendar_month')->orWhereNotNull('field_values.calendar_year')),
            FieldTypeEnum::Select, FieldTypeEnum::Radio => $value->whereNotNull('field_values.value_list_item_id'),
            FieldTypeEnum::Multiselect => $value->whereNotNull('field_values.value_list_item_ids')->whereJsonLength('field_values.value_list_item_ids', '>', 0),
            FieldTypeEnum::Relation => $value->where(fn (QueryBuilder $value) => $value->whereNotNull('field_values.related_contact_id')->orWhereNotNull('field_values.related_entity_id')),
            FieldTypeEnum::File, FieldTypeEnum::Image, FieldTypeEnum::Avatar => $value->whereNotNull('field_values.value_file_id'),
            FieldTypeEnum::Address => $this->holdsAnAddress($value, $condition),
            default => $value->whereNotNull('field_values.value_folded')->where('field_values.value_folded', '!=', ''),
        };
    }

    private function holdsAnAddress(QueryBuilder $value, FilterCondition $condition): void
    {
        $value->whereNotNull('field_values.value_parts_folded');
        $parts = $this->comparesAnAddressPart($condition) ? [$this->part($condition)] : FieldValue::ADDRESS_PARTS;

        $value->where(function (QueryBuilder $value) use ($parts): void {
            foreach ($parts as $part) {
                $value->orWhere("field_values.value_parts_folded->{$part}", '!=', '');
            }
        });
    }

    /** @param  list<int>  $fieldIds */
    private function values(array $fieldIds, Closure $constraint): Closure
    {
        return function (QueryBuilder $value) use ($fieldIds, $constraint): void {
            $value->selectRaw('1')
                ->from('field_values')
                ->whereColumn('field_values.valuable_id', 'contacts.id')
                ->where('field_values.valuable_type', new Contact()->getMorphClass())
                ->whereIn('field_values.field_id', $fieldIds)
                ->where('field_values.is_detached', false)
                ->where(fn (QueryBuilder $value) => $constraint($value));
        };
    }

    private function partColumn(QueryBuilder $value, FilterCondition $condition): string
    {
        return $value->getGrammar()->wrap("field_values.value_parts_folded->{$this->part($condition)}");
    }

    private function part(FilterCondition $condition): string
    {
        $part = $condition->parameters['part'] ?? null;

        return in_array($part, FieldValue::ADDRESS_PARTS, true) ? $part : 'city';
    }

    private function comparesAnAddressPart(FilterCondition $condition): bool
    {
        return $condition->fields !== []
            && $condition->fields[0]->type === FieldTypeEnum::Address
            && $condition->operator !== null
            && ! in_array($condition->operator, self::PRESENCE_OPERATORS, true);
    }

    private function comparesItems(FilterCondition $condition): bool
    {
        return $condition->operator !== null
            && in_array($condition->operator, self::ITEM_OPERATORS, true)
            && in_array($condition->fields[0]->type, [FieldTypeEnum::Select, FieldTypeEnum::Radio, FieldTypeEnum::Multiselect], true);
    }

    /** @param  Collection<int, Field>  $fields */
    private function itemProblem(FilterCondition $condition, Collection $fields): ?string
    {
        $lists = $fields->pluck('value_list_id')->unique()->values();

        if ($lists->count() !== 1 || $lists->first() === null) {
            return __('These fields offer choices from different value lists, so they cannot share a choice. Give each its own condition.');
        }

        $items = array_values(array_unique(array_map(intval(...), (array) $condition->value)));
        $found = ValueListItem::query()->where('value_list_id', $lists->first())->whereIn('id', $items)->count();

        return $found === count($items)
            ? null
            : __('A choice this condition names was deleted from its value list. Choose another one, or remove the condition.');
    }

    /** @param  Collection<int, Field>  $fields */
    private function relationTarget(Collection $fields): RelationTargetEnum
    {
        return $fields->first()->relation_target ?? RelationTargetEnum::Contact;
    }

    /** @param  Collection<int, Field>  $fields */
    private function relatedRecordId(FilterCondition $condition, Collection $fields, FilterScope $scope): ?int
    {
        $uuid = (string) $condition->value;

        $id = $this->relationTarget($fields) === RelationTargetEnum::Entity
            ? Entity::query()->where('vault_id', $scope->vault->id)->where('uuid', $uuid)->value('id')
            : Contact::query()->where('vault_id', $scope->vault->id)->where('uuid', $uuid)->value('id');

        return $id === null ? null : (int) $id;
    }
}
