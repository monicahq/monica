<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\OccurrenceWindow;
use App\Models\FieldValue;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class OccurrenceWindowTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_covers_a_window_inside_one_year_with_one_range(): void
    {
        $this->assertSame([[1210, 1220]], OccurrenceWindow::between(CarbonImmutable::parse('2026-12-10'), CarbonImmutable::parse('2026-12-20')));
    }

    #[Test]
    public function it_splits_a_window_crossing_the_end_of_the_year(): void
    {
        $this->assertSame(
            [[1210, 1231], [101, 109]],
            OccurrenceWindow::between(CarbonImmutable::parse('2026-12-10'), CarbonImmutable::parse('2027-01-09')),
        );
    }

    #[Test]
    public function it_brings_the_twenty_ninth_of_february_round_on_the_twenty_eighth_in_a_common_year(): void
    {
        $this->assertSame(
            [[201, 228], [229, 229]],
            OccurrenceWindow::between(CarbonImmutable::parse('2027-02-01'), CarbonImmutable::parse('2027-02-28')),
        );
        $this->assertSame([[301, 305]], OccurrenceWindow::between(CarbonImmutable::parse('2027-03-01'), CarbonImmutable::parse('2027-03-05')));
        $this->assertSame([[201, 228]], OccurrenceWindow::between(CarbonImmutable::parse('2028-02-01'), CarbonImmutable::parse('2028-02-28')));
    }

    #[Test]
    public function it_covers_the_whole_year_when_the_window_is_a_year_or_longer(): void
    {
        $this->assertSame([[101, 1231]], OccurrenceWindow::between(CarbonImmutable::parse('2026-12-10'), CarbonImmutable::parse('2027-12-10')));
    }

    #[Test]
    public function it_reads_the_month_and_day_out_of_a_stored_date_on_the_running_database(): void
    {
        $value = FieldValue::factory()->create(['value_string' => null, 'value_date' => '1904-02-29']);

        $row = DB::table('field_values')
            ->where('id', $value->id)
            ->selectRaw(sprintf('%s as day, %s as month', OccurrenceWindow::dayExpression('value_date'), OccurrenceWindow::monthExpression('value_date')))
            ->first();

        $this->assertSame(229, (int) $row->day);
        $this->assertSame(2, (int) $row->month);
    }
}
