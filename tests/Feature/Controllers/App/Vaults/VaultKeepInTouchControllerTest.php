<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class VaultKeepInTouchControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_the_board_with_every_lane(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Jim', 'last_name' => 'Halpert']);
        ContactRhythm::factory()->create(['contact_id' => $jim->id, 'interval_count' => 1, 'interval_unit' => 'week']);

        $this->actingAs($user)
            ->get(route('vaults.keepInTouch.index', $vault))
            ->assertOk()
            ->assertSeeText('Keep in touch')
            ->assertSeeText('Not decided yet')
            ->assertSeeText('Another rhythm')
            ->assertSeeText('Jim Halpert');
    }

    #[Test]
    public function it_narrows_the_board_to_the_people_a_filter_matches(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Kevin', 'last_name' => 'Malone']);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Creed', 'last_name' => 'Bratton']);

        $this->actingAs($user)
            ->get(route('vaults.keepInTouch.index', ['vault' => $vault, 'query' => 'kev']))
            ->assertOk()
            ->assertSeeText('Kevin Malone')
            ->assertDontSeeText('Creed Bratton');
    }
}
