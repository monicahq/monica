<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Models\FieldValue;
use App\Models\RecurringDateOccurrence;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/**
 * Write down the Gregorian days a recurring date in another calendar falls on, from the first day
 * of yesterday's month to 400 days ahead, in place of those written before, so a smart list can
 * filter on them, the days of this month already gone included, for a reader still on yesterday.
 */
class ProjectRecurringDateOccurrences
{
    public const int DAYS_AHEAD = 400;

    public function __construct(
        private readonly FieldValue $fieldValue,
    ) {}

    public function execute(): int
    {
        $today = CarbonImmutable::today();
        $date = $this->fieldValue->calendar_system->isGregorian() ? null : $this->fieldValue->calendarDate();
        $days = $date?->occurrencesBetween($today->subDay()->startOfMonth(), $today->addDays(self::DAYS_AHEAD)) ?? [];

        DB::transaction(function () use ($days): void {
            RecurringDateOccurrence::query()->where('field_value_id', $this->fieldValue->id)->delete();

            RecurringDateOccurrence::query()->insert(array_map(fn (CarbonImmutable $day): array => [
                'account_id' => $this->fieldValue->account_id,
                'vault_id' => $this->fieldValue->vault_id,
                'field_value_id' => $this->fieldValue->id,
                'occurs_on' => $day->toDateString(),
            ], $days));
        });

        return count($days);
    }
}
