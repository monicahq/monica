<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\FilterMatchEnum;

/**
 * A group of a definition as it was read: whether every child or any child has to hold, its
 * children, and where it sits in the tree.
 */
class FilterGroup
{
    /**
     * @param  list<FilterGroup|FilterCondition>  $nodes
     * @param  list<int>  $path
     */
    public function __construct(
        public readonly FilterMatchEnum $match,
        public readonly array $nodes,
        public readonly array $path,
    ) {}
}
