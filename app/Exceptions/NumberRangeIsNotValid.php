<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Exceptions;

use RuntimeException;

class NumberRangeIsNotValid extends RuntimeException
{
    /** @param  array<string, mixed>|null  $options */
    public static function inverted(?array $options): self
    {
        return new self(__('validation.gte.numeric', [
            'attribute' => mb_strtolower(__('Largest')),
            'value' => $options['min'] ?? null,
        ]));
    }
}
