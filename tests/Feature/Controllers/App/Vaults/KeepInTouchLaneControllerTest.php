<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KeepInTouchLaneControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_answers_the_next_page_of_a_lane(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        foreach (range(1, 21) as $index) {
            Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Dunder', 'last_name' => sprintf('Mifflin %02d', $index)]);
        }

        $this->actingAs($user)
            ->get(route('vaults.keepInTouch.lanes.show', ['vault' => $vault, 'lane' => 'undecided', 'page' => 2]))
            ->assertOk()
            ->assertSeeText('Dunder Mifflin 21')
            ->assertDontSeeText('Dunder Mifflin 01');
    }

    #[Test]
    public function it_answers_not_found_for_a_lane_that_does_not_exist(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)
            ->get(route('vaults.keepInTouch.lanes.show', ['vault' => $vault, 'lane' => 'never']))
            ->assertNotFound();
    }
}
