<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Exceptions;

use Illuminate\Validation\ValidationException;

class SmartListDefinitionIsNotSavable extends ValidationException
{
    /** @var list<array{path: list<int>, kind: string, reason: string}> */
    public array $issues = [];

    /** @param  list<array{path: list<int>, kind: string, reason: string}>  $issues */
    public static function because(string $key, array $issues): self
    {
        $exception = static::withMessages([$key => $issues[0]['reason']]);
        $exception->issues = $issues;

        return $exception;
    }
}
