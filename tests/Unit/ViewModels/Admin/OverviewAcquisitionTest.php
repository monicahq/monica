<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Admin;

use App\Enums\NumberFormatEnum;
use App\Models\Account;
use App\Models\User;
use App\ViewModels\Admin\OverviewAcquisition;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class OverviewAcquisitionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_falls_back_to_thirty_days_for_a_period_it_does_not_know(): void
    {
        $this->assertSame('30', OverviewAcquisition::periodFrom('abc'));
        $this->assertSame('30', OverviewAcquisition::periodFrom(''));
        $this->assertSame('30', OverviewAcquisition::periodFrom(null));
        $this->assertSame('12m', OverviewAcquisition::periodFrom('12m'));
    }

    /** @return array<string, array{string, int}> */
    public static function periods(): array
    {
        return [
            'a week' => ['7', 7],
            'a month' => ['30', 30],
            'a quarter' => ['90', 90],
            'a year' => ['12m', 12],
        ];
    }

    #[Test]
    #[DataProvider('periods')]
    public function it_draws_one_bar_per_day_or_per_month_of_the_period(string $period, int $bars): void
    {
        $this->assertCount($bars, new OverviewAcquisition(user: $this->viewer(), period: $period)->bars());
    }

    #[Test]
    public function it_counts_an_account_on_the_day_of_the_administrator_and_not_the_day_of_the_server(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 14)->setTime(12, 0));
        Account::factory()->create(['created_at' => now()->setTime(3, 0)]);
        Account::factory()->create(['created_at' => now()->setTime(6, 0)]);

        $bars = new OverviewAcquisition(user: $this->viewer('America/Toronto'), period: '7')->bars();

        $this->assertSame(1, $bars[5]['count']);
        $this->assertSame(1, $bars[6]['count']);
    }

    #[Test]
    public function it_leaves_out_an_account_older_than_the_period(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 14)->setTime(12, 0));
        Account::factory()->create(['created_at' => now()->subDays(7)]);
        Account::factory()->create(['created_at' => now()->subDays(6)]);

        $this->assertSame(1, new OverviewAcquisition(user: $this->viewer(), period: '7')->newAccounts());
    }

    #[Test]
    public function it_names_the_most_recent_day_when_two_days_tie(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 14)->setTime(12, 0));
        Account::factory()->count(2)->create(['created_at' => now()->subDays(3)]);
        Account::factory()->count(2)->create(['created_at' => now()->subDays(1)]);
        Account::factory()->create(['created_at' => now()]);

        $acquisition = new OverviewAcquisition(user: $this->viewer(), period: '7');
        $bars = $acquisition->bars();

        $this->assertTrue($bars[5]['best']);
        $this->assertFalse($bars[3]['best']);
        $this->assertSame('2', $acquisition->bestLabel());
        $this->assertSame('Dec 13', $acquisition->bestWhen());
        $this->assertSame('2 new accounts', $acquisition->readout()['phrase']);
    }

    #[Test]
    public function it_draws_a_period_without_account_empty_and_without_a_best_bar(): void
    {
        $acquisition = new OverviewAcquisition(user: $this->viewer(), period: '30');

        $this->assertSame(0, $acquisition->newAccounts());
        $this->assertSame('0', $acquisition->bestLabel());
        $this->assertNull($acquisition->bestWhen());
        $this->assertSame([], array_filter(array_column($acquisition->bars(), 'best')));
        $this->assertSame(4, $acquisition->ceiling());
        $this->assertSame([0, 1, 2, 3, 4], $acquisition->guides());
        $this->assertSame('0 new accounts', $acquisition->readout()['phrase']);
    }

    /** @return array<string, array{int, int}> */
    public static function busiestDays(): array
    {
        return [
            'a few' => [3, 4],
            'thirty one' => [31, 40],
            'four hundred' => [400, 400],
            'five' => [5, 6],
        ];
    }

    #[Test]
    #[DataProvider('busiestDays')]
    public function it_rounds_the_scale_up_to_a_tidy_ceiling_above_the_busiest_day(int $busiest, int $ceiling): void
    {
        Account::factory()->count($busiest)->create(['created_at' => now()]);

        $acquisition = new OverviewAcquisition(user: $this->viewer(), period: '7');

        $this->assertSame($ceiling, $acquisition->ceiling());
        $this->assertSame(100.0, round($acquisition->bars()[6]['height'] / ($busiest / $ceiling), 0));
    }

    #[Test]
    public function it_draws_twelve_calendar_months_ending_with_the_current_one(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 14)->setTime(12, 0));
        Account::factory()->create(['created_at' => now()->setDate(2026, 1, 1)->setTime(0, 30)]);
        Account::factory()->create(['created_at' => now()->setDate(2025, 12, 31)->setTime(12, 0)]);
        Account::factory()->count(2)->create(['created_at' => now()->setDate(2026, 12, 1)]);

        $acquisition = new OverviewAcquisition(user: $this->viewer(), period: '12m');
        $bars = $acquisition->bars();

        $this->assertSame('January 2026', $bars[0]['when']);
        $this->assertSame('December 2026', $bars[11]['when']);
        $this->assertSame(1, $bars[0]['count']);
        $this->assertSame(2, $bars[11]['count']);
        $this->assertSame(3, $acquisition->newAccounts());
        $this->assertSame('Best month', $acquisition->bestCaption());
        $this->assertSame('Dec 2026', $acquisition->bestWhen());
        $this->assertSame('New accounts, by month.', $acquisition->subtitle());
    }

    #[Test]
    public function it_names_what_the_figures_cover_at_one_and_at_many(): void
    {
        $this->assertSame('in the last 7 days', new OverviewAcquisition(user: $this->viewer(), period: '7')->coverage());
        $this->assertSame('in the last 90 days', new OverviewAcquisition(user: $this->viewer(), period: '90')->coverage());
        $this->assertSame('in the last 12 months', new OverviewAcquisition(user: $this->viewer(), period: '12m')->coverage());
    }

    #[Test]
    public function it_marks_the_chosen_period_and_keeps_it_in_the_link_of_every_choice(): void
    {
        $options = new OverviewAcquisition(user: $this->viewer(), period: '90')->options();

        $this->assertSame(['7', '30', '90', '12m'], array_column($options, 'value'));
        $this->assertSame([false, false, true, false], array_column($options, 'selected'));
        $this->assertSame(route('admin.overview.index', ['period' => '12m']), $options[3]['url']);
    }

    #[Test]
    public function it_labels_the_first_bar_the_last_bar_and_a_few_between_without_crowding_the_end(): void
    {
        $seven = array_column(new OverviewAcquisition(user: $this->viewer(), period: '7')->bars(), 'tick');
        $thirty = array_column(new OverviewAcquisition(user: $this->viewer(), period: '30')->bars(), 'tick');
        $year = array_column(new OverviewAcquisition(user: $this->viewer(), period: '12m')->bars(), 'tick');

        $this->assertNotNull($seven[0]);
        $this->assertNotNull($seven[6]);
        $this->assertNotNull($thirty[0]);
        $this->assertNotNull($thirty[29]);
        $this->assertNull($thirty[28]);
        $this->assertNotNull($year[0]);
        $this->assertNotNull($year[11]);
        $this->assertNull($year[10]);
    }

    #[Test]
    public function it_groups_the_thousands_of_a_figure_as_the_administrator_reads_them(): void
    {
        $michael = $this->viewer()->forceFill(['number_format' => NumberFormatEnum::DotAndComma]);

        $chart = new class($michael, '7') extends OverviewAcquisition
        {
            public function newAccounts(): int
            {
                return 1200;
            }
        };

        $this->assertSame('1.200', $chart->newAccountsLabel());
    }

    private function viewer(string $timezone = 'UTC'): User
    {
        return new User()->forceFill(['timezone' => $timezone]);
    }
}
