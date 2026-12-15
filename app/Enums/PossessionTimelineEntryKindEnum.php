<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

enum PossessionTimelineEntryKindEnum: string
{
    case Transaction = 'transaction';
    case Insurance = 'insurance';
    case Valuation = 'valuation';
    case Provenance = 'provenance';
    case Maintenance = 'maintenance';
    case LoanStarted = 'loan_started';
    case LoanReturned = 'loan_returned';
    case Stay = 'stay';
}
