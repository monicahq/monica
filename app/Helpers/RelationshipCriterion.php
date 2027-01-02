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
use App\Enums\RelationshipStatusEnum;
use App\Models\Contact;
use App\Models\RelationshipType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;

/**
 * Whether a contact has a relationship, optionally of one type, held one way round, with one
 * person and in one status. Every parameter given has to hold for the same relationship.
 */
class RelationshipCriterion implements FilterCriterion
{
    /** @return list<FilterOperatorEnum> */
    public function operators(FilterCondition $condition, FilterScope $scope): array
    {
        return [FilterOperatorEnum::Has, FilterOperatorEnum::DoesNotHave];
    }

    public function valueKind(FilterCondition $condition, FilterOperatorEnum $operator, FilterScope $scope): FilterValueEnum
    {
        return FilterValueEnum::None;
    }

    public function incompleteReason(FilterCondition $condition, FilterScope $scope): ?string
    {
        return null;
    }

    public function invalidReason(FilterCondition $condition, FilterScope $scope): ?string
    {
        $type = $condition->parameters['type'] ?? null;
        $contact = $condition->parameters['contact'] ?? null;
        $status = $condition->parameters['status'] ?? null;
        $role = $condition->parameters['role'] ?? null;

        if ($type !== null && $this->type($type, $scope) === null) {
            return __('A relationship type this condition names was deleted. Choose another one, or remove the condition.');
        }

        if ($contact !== null && ! Contact::query()->where('vault_id', $scope->vault->id)->where('uuid', (string) $contact)->exists()) {
            return __('A person this condition names was deleted. Choose somebody else, or remove the condition.');
        }

        if ($status !== null && RelationshipStatusEnum::tryFrom((string) $status) === null) {
            return __('This status does not exist.');
        }

        if ($role !== null && ! in_array($role, ['a', 'b'], true)) {
            return __('This role does not exist.');
        }

        return null;
    }

    /** @param  Builder<Contact>  $query */
    public function apply(Builder $query, FilterCondition $condition, FilterScope $scope): void
    {
        $sides = $this->sides($condition, $scope);

        if ($condition->operator === FilterOperatorEnum::DoesNotHave) {
            foreach ($sides as $side) {
                $query->whereNotExists($side);
            }

            return;
        }

        $query->where(function (Builder $query) use ($sides): void {
            foreach ($sides as $side) {
                $query->orWhereExists($side);
            }
        });
    }

    /**
     * One subquery per side the contact may hold, rather than one subquery with an or, so each
     * reads the index of its own side.
     *
     * @return list<\Closure(QueryBuilder): void>
     */
    private function sides(FilterCondition $condition, FilterScope $scope): array
    {
        $type = isset($condition->parameters['type']) ? $this->type($condition->parameters['type'], $scope) : null;
        $contactId = isset($condition->parameters['contact'])
            ? Contact::query()->where('vault_id', $scope->vault->id)->where('uuid', (string) $condition->parameters['contact'])->value('id')
            : null;
        $status = $condition->parameters['status'] ?? null;
        $role = $type === null || $type->is_symmetric ? null : ($condition->parameters['role'] ?? null);

        $side = fn (string $held, string $other): \Closure => function (QueryBuilder $relationship) use ($held, $other, $type, $contactId, $status): void {
            $relationship->selectRaw('1')
                ->from('relationships')
                ->join('contacts as other_contacts', 'other_contacts.id', '=', "relationships.{$other}")
                ->whereColumn('relationships.vault_id', 'contacts.vault_id')
                ->whereColumn("relationships.{$held}", 'contacts.id')
                ->whereNull('relationships.deleted_at')
                ->whereNull('other_contacts.deleted_at')
                ->when($type !== null, fn (QueryBuilder $relationship) => $relationship->where('relationships.relationship_type_id', $type->id))
                ->when($status !== null, fn (QueryBuilder $relationship) => $relationship->where('relationships.status', $status))
                ->when($contactId !== null, fn (QueryBuilder $relationship) => $relationship->where("relationships.{$other}", $contactId));
        };

        return array_values(array_filter([
            $role === 'b' ? null : $side('contact_a_id', 'contact_b_id'),
            $role === 'a' ? null : $side('contact_b_id', 'contact_a_id'),
        ]));
    }

    private function type(mixed $uuid, FilterScope $scope): ?RelationshipType
    {
        return RelationshipType::query()
            ->where('account_id', $scope->vault->account_id)
            ->where('uuid', (string) $uuid)
            ->first();
    }
}
