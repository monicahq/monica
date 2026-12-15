<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

enum AccountImportOutcomeEnum: string
{
    case Imported = 'imported';
    case MergedIntoMe = 'merged_into_me';
    case LeftOut = 'left_out';
}
