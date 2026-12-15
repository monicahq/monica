<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\PossessionProvenanceDatePrecisionEnum;
use App\Enums\PossessionTimelineEntryKindEnum;
use App\Enums\PossessionTimelineSectionEnum;
use App\Models\PossessionInsuranceRecord;
use App\Models\PossessionLoan;
use App\Models\PossessionLocationStay;
use App\Models\PossessionMaintenanceRecord;
use App\Models\PossessionProvenanceEvent;
use App\Models\PossessionTransaction;
use App\Models\PossessionValuation;
use Carbon\CarbonImmutable;

class PossessionTimelineEntry
{
    public function __construct(
        public readonly PossessionTimelineSectionEnum $section,
        public readonly PossessionTimelineEntryKindEnum $kind,
        public readonly PossessionTransaction|PossessionInsuranceRecord|PossessionValuation|PossessionProvenanceEvent|PossessionMaintenanceRecord|PossessionLoan|PossessionLocationStay $record,
        public readonly ?CarbonImmutable $date,
        public readonly PossessionProvenanceDatePrecisionEnum $precision = PossessionProvenanceDatePrecisionEnum::Day,
        public readonly bool $isCurrent = false,
        public readonly bool $isAcquisition = false,
    ) {}
}
