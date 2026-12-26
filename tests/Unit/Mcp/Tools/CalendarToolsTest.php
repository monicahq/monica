<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Mcp\Tools;

use App\Mcp\Servers\MonicaServer;
use App\Mcp\Tools\GetCalendarYear;
use App\Mcp\Tools\ListCalendarOccurrences;
use App\Mcp\Tools\ListCalendars;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CalendarToolsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_calendars(): void
    {
        MonicaServer::actingAs(User::factory()->create())
            ->tool(ListCalendars::class)
            ->assertOk()
            ->assertSee('islamic-umalqura');
    }

    #[Test]
    public function it_reads_the_months_of_a_year(): void
    {
        MonicaServer::actingAs(User::factory()->create())
            ->tool(GetCalendarYear::class, ['calendar' => 'hebrew', 'year' => 5784])
            ->assertOk()
            ->assertSee('Adar I');
    }

    #[Test]
    public function it_answers_that_an_unknown_calendar_does_not_exist(): void
    {
        MonicaServer::actingAs(User::factory()->create())
            ->tool(GetCalendarYear::class, ['calendar' => 'mayan', 'year' => 2026])
            ->assertHasErrors(['That calendar does not exist.']);
    }

    #[Test]
    public function it_lists_the_days_a_date_comes_round(): void
    {
        MonicaServer::actingAs(User::factory()->create())
            ->tool(ListCalendarOccurrences::class, ['calendar' => 'chinese', 'month' => 1, 'day' => 15, 'from' => '2026-12-17', 'count' => 2])
            ->assertOk()
            ->assertSee(['2027-02-20', '2028-02-09']);
    }

    #[Test]
    public function it_refuses_a_leap_month_the_year_does_not_have(): void
    {
        MonicaServer::actingAs(User::factory()->create())
            ->tool(ListCalendarOccurrences::class, ['calendar' => 'chinese', 'year' => 2027, 'month' => 6, 'day' => 1, 'is_leap_month' => true])
            ->assertHasErrors(['This year has no leap month 6.']);
    }
}
