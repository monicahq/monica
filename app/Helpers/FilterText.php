<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\FilterOperatorEnum;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Text comparisons on a column already in lower case, byte for byte on every database. The value is
 * lowered the same way, its wildcards escaped with `!`, which every database accepts as an escape
 * character, and MySQL is told to compare bytes, since its collation would call é and e the same.
 */
class FilterText
{
    public static function apply(Builder $query, string $column, FilterOperatorEnum $operator, string $value): void
    {
        $folded = mb_strtolower(mb_trim($value));
        $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $folded);

        if ($operator === FilterOperatorEnum::Is) {
            $query->whereRaw(self::isMySql() ? "cast({$column} as binary) = cast(? as binary)" : "{$column} = ?", [$folded]);

            return;
        }

        $patterns = match ($operator) {
            FilterOperatorEnum::Contains => ["%{$escaped}%"],
            FilterOperatorEnum::StartsWith => ["{$escaped}%"],
            FilterOperatorEnum::EndsWith => ["%{$escaped}"],
            default => self::domainPatterns($escaped),
        };

        $query->where(function (Builder $query) use ($column, $patterns): void {
            foreach ($patterns as $pattern) {
                $query->orWhereRaw(
                    self::isMySql() ? "cast({$column} as binary) like cast(? as binary) escape '!'" : "{$column} like ? escape '!'",
                    [$pattern],
                );
            }
        });
    }

    /**
     * Where a domain stands in an email address or a web address: after the at sign, or after the
     * scheme, with or without www, and before a path, a port or a query.
     *
     * @return list<string>
     */
    private static function domainPatterns(string $domain): array
    {
        $patterns = ["%@{$domain}"];

        foreach (['', 'www.'] as $prefix) {
            foreach (['', '/%', ':%', '?%'] as $suffix) {
                $patterns[] = "%://{$prefix}{$domain}{$suffix}";
                $patterns[] = "{$prefix}{$domain}{$suffix}";
            }
        }

        return $patterns;
    }

    private static function isMySql(): bool
    {
        return in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true);
    }
}
