<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Enums\DateFormatEnum;
use App\Helpers\KeepInTouchSchedule;
use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\ViewModels\Vaults\KeepInTouchRow;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KeepInTouchRowTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string|null, string|null, string, string, string}> */
    public static function standings(): array
    {
        return [
            'upcoming' => ['2026-12-06', null, 'Keep in touch', 'Next in 4 weeks', 'neutral'],
            'due today' => ['2026-11-07', null, 'Time to reconnect', 'Today', 'info'],
            'overdue' => ['2026-10-01', null, 'It’s been a while', '5 weeks past', 'warning'],
            'snoozed' => ['2026-10-01', '2026-12-20', 'Keep in touch', 'Snoozed until 20 December', 'neutral'],
        ];
    }

    #[Test]
    #[DataProvider('standings')]
    public function it_says_where_things_stand_without_alarm(?string $lastInTouch, ?string $snoozedUntil, string $headline, string $standing, string $tone): void
    {
        $row = $this->row(lastInTouch: $lastInTouch, snoozedUntil: $snoozedUntil);

        $this->assertSame($headline, $row->headline());
        $this->assertSame($standing, $row->standing());
        $this->assertSame($tone, $row->tone());
    }

    #[Test]
    public function it_says_how_long_ago_last_in_touch_was_or_that_there_is_none(): void
    {
        $this->assertSame('3 weeks ago', $this->row(lastInTouch: '2026-11-16')->sinceLastInTouch());
        $this->assertSame('Not yet', $this->row(lastInTouch: null)->sinceLastInTouch());
    }

    #[Test]
    public function it_writes_a_length_of_time_in_the_unit_that_reads_naturally(): void
    {
        $row = $this->row(lastInTouch: null);

        $this->assertSame('13 days', $row->span(13));
        $this->assertSame('2 weeks', $row->span(14));
        $this->assertSame('8 weeks', $row->span(60));
        $this->assertSame('2 months', $row->span(61));
        $this->assertSame('24 months', $row->span(729));
        $this->assertSame('2 years', $row->span(730));
        $this->assertSame('20 years', $row->span(7640));
    }

    #[Test]
    public function it_places_today_and_the_suggested_moment_on_the_line(): void
    {
        $upcoming = $this->row(lastInTouch: '2026-11-17')->track();

        $this->assertSame(['start' => 'Last in touch · 17 November', 'today' => 67, 'next' => 100, 'snooze' => null], $upcoming);

        $overdue = $this->row(lastInTouch: '2026-10-07')->track();

        $this->assertSame(100, $overdue['today']);
        $this->assertSame(51, $overdue['next']);
    }

    #[Test]
    public function it_starts_the_line_on_the_day_the_rhythm_started_until_there_is_a_life_event(): void
    {
        $this->assertSame('Started · 1 December', $this->row(lastInTouch: null)->track()['start']);
    }

    #[Test]
    public function it_names_the_days_the_snooze_menu_offers(): void
    {
        $choices = $this->row(lastInTouch: null)->snoozeChoices();

        $this->assertSame(['2026-12-08', '2026-12-14', '2027-01-07'], array_column($choices, 'until'));
        $this->assertSame(['Until tomorrow', 'For one week', 'For one month'], array_column($choices, 'label'));
        $this->assertSame('7 January 2027', $choices[2]['date']);
    }

    private function row(?string $lastInTouch, ?string $snoozedUntil = null): KeepInTouchRow
    {
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        $user = User::factory()->create(['date_format' => DateFormatEnum::MonthSpelled]);
        $kevin = Contact::factory()->create(['last_interaction_at' => $lastInTouch]);
        $rhythm = ContactRhythm::factory()->create([
            'contact_id' => $kevin->id,
            'started_on' => '2026-12-01',
            'snoozed_until' => $snoozedUntil,
        ]);

        return new KeepInTouchRow(schedule: KeepInTouchSchedule::for(rhythm: $rhythm->load('contact'), user: $user), user: $user);
    }
}
