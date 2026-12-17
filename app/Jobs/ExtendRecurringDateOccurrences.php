<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Jobs;

use App\Actions\ProjectRecurringDateOccurrences;
use App\Enums\CalendarSystemEnum;
use App\Enums\FieldTypeEnum;
use App\Models\Field;
use App\Models\FieldValue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Write down again the days every recurring date in another calendar falls on, so the window of
 * 400 days moves forward each day and a value copied without its days gets them. Once a day is
 * enough: a smart list asks about a day at the earliest, and the window keeps yesterday for the
 * time zones still on it.
 */
class ExtendRecurringDateOccurrences implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        FieldValue::query()
            ->whereIn('calendar_system', CalendarSystemEnum::otherThanGregorian())
            ->whereIn('field_id', Field::query()->where('type', FieldTypeEnum::RecurringDate->value)->select('id'))
            ->lazyById()
            ->each(fn (FieldValue $value): int => new ProjectRecurringDateOccurrences(fieldValue: $value)->execute());
    }
}
