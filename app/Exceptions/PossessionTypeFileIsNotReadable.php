<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Exceptions;

use RuntimeException;

class PossessionTypeFileIsNotReadable extends RuntimeException
{
    /** @param  list<string>  $problems */
    public function __construct(
        public readonly array $problems,
    ) {
        parent::__construct(implode(' ', $problems));
    }
}
