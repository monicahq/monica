<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

/**
 * The shape of the value a condition carries, which decides the input the builder shows and what the API accepts.
 */
enum FilterValueEnum: string
{
    case None = 'none';

    case Text = 'text';

    case Number = 'number';

    case NumberRange = 'number_range';

    case Date = 'date';

    case DateRange = 'date_range';

    case Month = 'month';

    case Duration = 'duration';

    case Item = 'item';

    case Items = 'items';

    case Record = 'record';
}
