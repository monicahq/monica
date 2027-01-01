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
 * Laravel lists the plural rules of each Spanish country but not of es_419, the code for Latin
 * America as a whole, and answers an unlisted code with the first wording for every number.
 */
class RegionalMessageSelector extends MessageSelector
{
    #[Override]
    public function getPluralIndex(mixed $locale, mixed $number): int
    {
        return parent::getPluralIndex($locale === 'es_419' ? 'es' : $locale, $number);
    }
}
