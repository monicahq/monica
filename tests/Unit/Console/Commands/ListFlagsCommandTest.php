<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Console\Commands;

use App\Actions\ActivateFlagForEveryAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ListFlagsCommandTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_says_when_no_flag_is_declared(): void
    {
        Feature::forgetDrivers();

        $this->artisan('monica:list-flags')
            ->assertExitCode(0);
    }

    #[Test]
    public function it_lists_each_declared_flag_with_its_state_for_every_account_and_how_many_accounts_it_is_on_for(): void
    {
        Feature::discover('Tests\Fixtures\Features', base_path('tests/Fixtures/Features'));
        [$jim] = User::factory()->count(2)->create();
        $jim->account->features()->activate('example-capability');

        $this->artisan('monica:list-flags')
            ->expectsOutputToContain('example-capability: off for every account, on for 1 of 2 accounts')
            ->assertExitCode(0);

        new ActivateFlagForEveryAccount(flag: 'example-capability')->execute();
        Feature::flushCache();

        $this->artisan('monica:list-flags')
            ->expectsOutputToContain('example-capability: on for every account, on for 2 of 2 accounts')
            ->assertExitCode(0);
    }
}
