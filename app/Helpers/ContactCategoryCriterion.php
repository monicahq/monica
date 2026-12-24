<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Contracts\FilterCriterion;
use App\Enums\FilterOperatorEnum;
use App\Enums\FilterValueEnum;
use App\Enums\ValueListEnum;
use App\Models\Contact;
use App\Models\Field;
use App\Models\ValueListItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;

/**
 * The contact categories a contact holds, read the way {@see Contact::heldCategoriesOf()} reads
 * them: every attached value of a field on the account's Contact categories list.
 */
class ContactCategoryCriterion implements FilterCriterion
{
    /** @return list<FilterOperatorEnum> */
    public function operators(FilterCondition $condition, FilterScope $scope): array
    {
        return [FilterOperatorEnum::HasAnyOf, FilterOperatorEnum::HasAllOf, FilterOperatorEnum::HasNoneOf, FilterOperatorEnum::HasAny, FilterOperatorEnum::HasNone];
    }

    public function valueKind(FilterCondition $condition, FilterOperatorEnum $operator, FilterScope $scope): FilterValueEnum
    {
        return in_array($operator, [FilterOperatorEnum::HasAny, FilterOperatorEnum::HasNone], true)
            ? FilterValueEnum::None
            : FilterValueEnum::Items;
    }

    public function incompleteReason(FilterCondition $condition, FilterScope $scope): ?string
    {
        return null;
    }

    public function invalidReason(FilterCondition $condition, FilterScope $scope): ?string
    {
        $named = array_values(array_unique(array_map(intval(...), (array) $condition->value)));
        $found = $this->items($scope)->whereIn('value_list_items.id', $named)->count();

        return $found === count($named)
            ? null
            : __('A category this condition names was deleted. Choose another one, or remove the condition.');
    }

    /** @param  Builder<Contact>  $query */
    public function apply(Builder $query, FilterCondition $condition, FilterScope $scope): void
    {
        $named = array_values(array_unique(array_map(intval(...), (array) $condition->value)));

        match ($condition->operator) {
            FilterOperatorEnum::HasAnyOf => $query->whereExists($this->holding($named, $scope)),
            FilterOperatorEnum::HasNoneOf => $query->whereNotExists($this->holding($named, $scope)),
            FilterOperatorEnum::HasAny => $query->whereExists($this->holding(null, $scope)),
            FilterOperatorEnum::HasNone => $query->whereNotExists($this->holding(null, $scope)),
            default => array_map(fn (int $item) => $query->whereExists($this->holding([$item], $scope)), $named),
        };
    }

    /**
     * The categories of the account, for the builder to offer.
     *
     * @return Builder<ValueListItem>
     */
    public function items(FilterScope $scope): Builder
    {
        return ValueListItem::query()
            ->whereHas('valueList', fn (Builder $list) => $list
                ->where('account_id', $scope->vault->account_id)
                ->where('key', ValueListEnum::ContactCategories->value));
    }

    /**
     * @param  list<int>|null  $items  null for any category at all
     * @return \Closure(QueryBuilder): void
     */
    private function holding(?array $items, FilterScope $scope): \Closure
    {
        return function (QueryBuilder $value) use ($items, $scope): void {
            $value->selectRaw('1')
                ->from('field_values')
                ->join('fields', 'fields.id', '=', 'field_values.field_id')
                ->join('value_lists', 'value_lists.id', '=', 'fields.value_list_id')
                ->where('value_lists.account_id', $scope->vault->account_id)
                ->where('value_lists.key', ValueListEnum::ContactCategories->value)
                ->where('field_values.valuable_type', new Contact()->getMorphClass())
                ->whereColumn('field_values.valuable_id', 'contacts.id')
                ->where('field_values.is_detached', false)
                ->when(! $scope->reachesSensitiveFields, fn (QueryBuilder $value) => $value->whereIn('fields.id', Field::query()->withoutSensitiveValues()->select('id')))
                ->when($items === null, fn (QueryBuilder $value) => $value->whereJsonLength('field_values.value_list_item_ids', '>', 0))
                ->when($items !== null, fn (QueryBuilder $value) => $value->where(function (QueryBuilder $held) use ($items): void {
                    foreach ($items as $item) {
                        $held->orWhereJsonContains('field_values.value_list_item_ids', $item);
                    }
                }));
        };
    }
}
