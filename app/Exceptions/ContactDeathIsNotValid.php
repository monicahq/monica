<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Exceptions;

use RuntimeException;

class ContactDeathIsNotValid extends RuntimeException
{
    public function __construct(
        string $message = '',
        public readonly ?string $field = null,
    ) {
        parent::__construct($message);
    }
}
