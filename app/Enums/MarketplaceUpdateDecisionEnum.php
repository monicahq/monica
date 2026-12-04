<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

enum MarketplaceUpdateDecisionEnum: string
{
    case Pending = 'pending';
    case Applied = 'applied';
    case Declined = 'declined';
}
