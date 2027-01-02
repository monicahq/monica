<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Admin;

use App\Models\Account;
use App\Models\Administrator;
use App\Models\MarketplaceListingVersion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class OverviewControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_offers_to_count_again(): void
    {
        $response = $this->actingAs($this->administrator())->get(route('admin.overview.index'));

        $response->assertSee('href="'.route('admin.overview.index').'"', escape: false);
    }

    #[Test]
    public function it_shows_the_acquisition_of_the_last_thirty_days_by_default(): void
    {
        Account::factory()->create(['created_at' => now()]);

        $response = $this->actingAs($this->administrator())->get(route('admin.overview.index'));

        $response->assertOk();
        $response->assertSeeText('Acquisition');
        $response->assertSeeText('New accounts, by day.');
        $response->assertSeeText('in the last 30 days');
        $response->assertSee('aria-label="2 new accounts, ', escape: false);
        $this->assertChosen('30', $response->getContent());
    }

    #[Test]
    public function it_follows_the_period_asked_for_and_keeps_it_when_counting_again(): void
    {
        $response = $this->actingAs($this->administrator())->get(route('admin.overview.index', ['period' => '12m']));

        $response->assertSeeText('New accounts, by month.');
        $response->assertSeeText('Best month');
        $this->assertChosen('12m', $response->getContent());
        $response->assertSee('href="'.route('admin.overview.index', ['period' => '12m']).'"', escape: false);
    }

    #[Test]
    public function it_falls_back_to_thirty_days_for_a_period_it_does_not_know(): void
    {
        $response = $this->actingAs($this->administrator())->get(route('admin.overview.index', ['period' => 'abc']));

        $response->assertOk();
        $this->assertChosen('30', $response->getContent());
    }

    #[Test]
    public function it_tells_an_administrator_nothing_is_waiting_when_the_queue_is_empty(): void
    {
        $response = $this->actingAs($this->administrator())->get(route('admin.overview.index'));

        $response->assertSeeText('Nothing is waiting for you');
        $response->assertSee('href="'.route('admin.moderation.index').'"', escape: false);
    }

    #[Test]
    public function it_tells_an_administrator_how_many_submissions_are_waiting(): void
    {
        MarketplaceListingVersion::factory()->count(2)->create();

        $response = $this->actingAs($this->administrator())->get(route('admin.overview.index'));

        $response->assertSeeText('2 marketplace submissions are waiting for a decision.');
        $response->assertDontSeeText('Nothing is waiting for you');
        $response->assertSee('href="'.route('admin.moderation.index').'"', escape: false);
    }

    #[Test]
    public function it_answers_for_every_period_of_the_acquisition(): void
    {
        $this->actingAs($this->administrator());

        foreach (['7', '30', '90', '12m'] as $period) {
            $this->get(route('admin.overview.index', ['period' => $period]))->assertOk();
        }
    }

    private function assertChosen(string $period, string $html): void
    {
        $this->assertMatchesRegularExpression('/href="'.preg_quote(route('admin.overview.index', ['period' => $period]), '/').'"\s+aria-current="true"/', $html);
    }

    private function administrator(): User
    {
        $michael = User::factory()->create(['first_name' => 'Michael', 'last_name' => 'Scott']);
        Administrator::factory()->create(['user_id' => $michael->id]);

        return $michael;
    }
}
