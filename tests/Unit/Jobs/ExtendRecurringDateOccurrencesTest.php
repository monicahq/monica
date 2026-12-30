<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Enums\CalendarSystemEnum;
use App\Jobs\ExtendRecurringDateOccurrences;
use App\Models\FieldValue;
use App\Models\RecurringDateOccurrence;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ExtendRecurringDateOccurrencesTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_moves_the_window_forward_and_drops_the_days_that_left_it(): void
    {
        CarbonImmutable::setTestNow('2028-01-25 02:40:00');

        $value = FieldValue::factory()->recurringDate()->create([
            'value_date' => null,
            'year_is_unknown' => true,
            'calendar_system' => CalendarSystemEnum::Chinese,
            'calendar_month' => 1,
            'calendar_day' => 15,
        ]);
        RecurringDateOccurrence::factory()->create(['field_value_id' => $value->id, 'occurs_on' => '2027-02-20']);
        $gregorian = FieldValue::factory()->recurringDate()->create(['value_date' => '1978-03-10']);

        dispatch(new ExtendRecurringDateOccurrences);

        $this->assertDatabaseMissing('recurring_date_occurrences', ['field_value_id' => $value->id, 'occurs_on' => '2027-02-20']);
        $this->assertDatabaseHas('recurring_date_occurrences', ['field_value_id' => $value->id, 'occurs_on' => '2028-02-09']);
        $this->assertDatabaseMissing('recurring_date_occurrences', ['field_value_id' => $gregorian->id]);
    }
}
