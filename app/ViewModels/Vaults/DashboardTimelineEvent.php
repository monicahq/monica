<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Vaults;

use App\Enums\DatePrecisionEnum;
use Carbon\CarbonImmutable;

final readonly class DashboardTimelineEvent
{
    public function __construct(
        public int $id,
        public string $uuid,
        public int $typeId,
        public ?string $title,
        public CarbonImmutable $happenedOn,
        public ?CarbonImmutable $endedOn,
        public DatePrecisionEnum $precision,
        public bool $userWasThere,
    ) {}
}
