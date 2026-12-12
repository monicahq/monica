<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\FilterCriterionEnum;
use App\Enums\FilterOperatorEnum;

/**
 * One condition of a definition as it was read: what it asks about, how it compares, the value it
 * carries, the template fields it names, the parameters of its criterion, and where it sits in the
 * tree, so a problem can be reported against it.
 */
class FilterCondition
{
    /**
     * @param  list<FieldIdentity>  $fields
     * @param  array<string, mixed>  $parameters
     * @param  list<int>  $path
     */
    public function __construct(
        public readonly FilterCriterionEnum $criterion,
        public readonly ?FilterOperatorEnum $operator,
        public readonly mixed $value,
        public readonly array $fields,
        public readonly array $parameters,
        public readonly array $path,
    ) {}
}
