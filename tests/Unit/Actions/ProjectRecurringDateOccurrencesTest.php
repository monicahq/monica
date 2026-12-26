<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\ProjectRecurringDateOccurrences;
use App\Enums\CalendarSystemEnum;
use App\Models\FieldValue;
use App\Models\RecurringDateOccurrence;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ProjectRecurringDateOccurrencesTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_writes_the_days_a_lunar_date_falls_on_over_the_next_four_hundred_days(): void
    {
        CarbonImmutable::setTestNow('2026-12-17 10:00:00');

        $value = FieldValue::factory()->recurringDate()->create([
            'value_date' => null,
            'year_is_unknown' => true,
            'calendar_system' => CalendarSystemEnum::Chinese,
            'calendar_month' => 1,
            'calendar_day' => 15,
        ]);

        $written = new ProjectRecurringDateOccurrences(fieldValue: $value)->execute();

        $this->assertSame(1, $written);
        $this->assertSame(
            ['2027-02-20'],
            RecurringDateOccurrence::query()->where('field_value_id', $value->id)->orderBy('occurs_on')->get()->map(fn (RecurringDateOccurrence $row): string => $row->occurs_on->toDateString())->all(),
        );
        $this->assertDatabaseHas('recurring_date_occurrences', ['field_value_id' => $value->id, 'vault_id' => $value->vault_id]);
    }

    #[Test]
    public function it_keeps_the_days_of_last_month_for_a_reader_still_on_its_last_day(): void
    {
        CarbonImmutable::setTestNow('2027-03-01 02:40:00');

        $value = FieldValue::factory()->recurringDate()->create([
            'value_date' => null,
            'year_is_unknown' => true,
            'calendar_system' => CalendarSystemEnum::Chinese,
            'calendar_month' => 1,
            'calendar_day' => 15,
        ]);

        new ProjectRecurringDateOccurrences(fieldValue: $value)->execute();

        $this->assertDatabaseHas('recurring_date_occurrences', ['field_value_id' => $value->id, 'occurs_on' => '2027-02-20']);
    }

    #[Test]
    public function it_removes_the_days_of_a_date_back_in_the_gregorian_calendar(): void
    {
        $value = FieldValue::factory()->recurringDate()->create(['value_date' => '1978-03-10']);
        RecurringDateOccurrence::factory()->create(['field_value_id' => $value->id]);

        $written = new ProjectRecurringDateOccurrences(fieldValue: $value)->execute();

        $this->assertSame(0, $written);
        $this->assertDatabaseMissing('recurring_date_occurrences', ['field_value_id' => $value->id]);
    }
}
