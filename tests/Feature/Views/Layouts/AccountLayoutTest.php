<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Layouts;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AccountLayoutTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_offers_full_access_to_a_free_account_on_the_vault_list(): void
    {
        $user = User::factory()->create(['first_name' => 'Stanley']);

        $this->actingAs($user)
            ->get(route('vaults.index'))
            ->assertOk()
            ->assertSee('aria-label="Free plan usage"', escape: false);
    }

    #[Test]
    public function the_name_of_the_application_in_the_bar_leads_to_the_vaults(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->blade('<x-account-layout>Anything</x-account-layout>')
            ->assertSee('href="'.route('vaults.index').'"', escape: false);
    }

    #[Test]
    public function it_draws_the_getting_started_guide_for_somebody_who_has_it_shown(): void
    {
        $this->actingAs(User::factory()->create(['shows_getting_started_guide' => true]))
            ->get(route('vaults.index'))
            ->assertOk()
            ->assertSee('0 of 8 completed');

        $this->actingAs(User::factory()->create(['shows_getting_started_guide' => false]))
            ->get(route('vaults.index'))
            ->assertOk()
            ->assertSee('id="getting-started"', escape: false)
            ->assertDontSee('0 of 8 completed');
    }
}
