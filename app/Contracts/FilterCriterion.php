<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Contracts;

use App\Enums\FilterOperatorEnum;
use App\Enums\FilterValueEnum;
use App\Helpers\FilterCondition;
use App\Helpers\FilterScope;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Builder;

/**
 * Something a condition can ask about a contact. It names the comparisons it offers and the value
 * each takes, says when a condition can no longer be evaluated, and narrows a query to the contacts
 * meeting a condition. A new criterion is added by implementing this, never by changing the tree.
 */
interface FilterCriterion
{
    /** @return list<FilterOperatorEnum> */
    public function operators(FilterCondition $condition, FilterScope $scope): array;

    public function valueKind(FilterCondition $condition, FilterOperatorEnum $operator, FilterScope $scope): FilterValueEnum;

    /** What the condition still lacks beyond its operator and value, in the reader's language, or null. */
    public function incompleteReason(FilterCondition $condition, FilterScope $scope): ?string;

    /** Why the condition can no longer be evaluated, in the reader's language, or null when it can. */
    public function invalidReason(FilterCondition $condition, FilterScope $scope): ?string;

    /** @param  Builder<Contact>  $query */
    public function apply(Builder $query, FilterCondition $condition, FilterScope $scope): void;
}
