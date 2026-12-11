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
use App\Models\Contact;
use App\Models\Group;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;

/**
 * The groups a contact is a member of, named by their identity so a renamed group keeps its
 * conditions. A member who left keeps the row and still counts, as the group's own screen lists them.
 */
class GroupCriterion implements FilterCriterion
{
    /** @return list<FilterOperatorEnum> */
    public function operators(FilterCondition $condition, FilterScope $scope): array
    {
        return [
            FilterOperatorEnum::BelongsToAnyOf,
            FilterOperatorEnum::BelongsToAllOf,
            FilterOperatorEnum::BelongsToNoneOf,
            FilterOperatorEnum::HasAny,
            FilterOperatorEnum::HasNone,
        ];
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
        $named = array_map(strval(...), (array) $condition->value);

        if ($named === []) {
            return null;
        }

        $found = Group::query()->where('vault_id', $scope->vault->id)->whereIn('uuid', $named)->count();

        return $found === count(array_unique($named))
            ? null
            : __('A group this condition names was deleted. Choose another one, or remove the condition.');
    }

    /** @param  Builder<Contact>  $query */
    public function apply(Builder $query, FilterCondition $condition, FilterScope $scope): void
    {
        $named = array_values(array_unique(array_map(strval(...), (array) $condition->value)));

        match ($condition->operator) {
            FilterOperatorEnum::BelongsToAnyOf => $query->whereExists($this->memberships($named)),
            FilterOperatorEnum::BelongsToNoneOf => $query->whereNotExists($this->memberships($named)),
            FilterOperatorEnum::BelongsToAllOf => array_map(fn (string $uuid) => $query->whereExists($this->memberships([$uuid])), $named),
            FilterOperatorEnum::HasAny => $query->whereExists($this->memberships(null)),
            default => $query->whereNotExists($this->memberships(null)),
        };
    }

    /**
     * @param  list<string>|null  $uuids
     * @return \Closure(QueryBuilder): void
     */
    private function memberships(?array $uuids): \Closure
    {
        return function (QueryBuilder $membership) use ($uuids): void {
            $membership->selectRaw('1')
                ->from('group_members')
                ->join('groups', 'groups.id', '=', 'group_members.group_id')
                ->whereColumn('group_members.contact_id', 'contacts.id')
                ->whereNull('group_members.deleted_at')
                ->whereNull('groups.deleted_at')
                ->whereColumn('groups.vault_id', 'contacts.vault_id')
                ->when($uuids !== null, fn (QueryBuilder $membership) => $membership->whereIn('groups.uuid', $uuids));
        };
    }
}
