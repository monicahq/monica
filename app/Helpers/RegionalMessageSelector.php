<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use Illuminate\Translation\MessageSelector;
use Override;

/**
 * Laravel answers a code it does not list with the first wording for every number. Two shipped
 * codes are not listed: es_419, Latin America as a whole, which follows Spanish, and sr_Latn,
 * Serbian written in Latin letters, which follows Serbian.
 */
class RegionalMessageSelector extends MessageSelector
{
    /** @var array<string, string> */
    private const array LISTED_CODES = [
        'es_419' => 'es',
        'sr_Latn' => 'sr',
    ];

    #[Override]
    public function getPluralIndex(mixed $locale, mixed $number): int
    {
        return parent::getPluralIndex(self::LISTED_CODES[$locale] ?? $locale, $number);
    }
}
