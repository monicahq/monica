<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SmartListPositionControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_smart_lists_in_order_with_keyboard_controls(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'Second list', 'position' => 2]);
        SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'First list', 'position' => 1]);

        $this->actingAs($user)->get(route('smartLists.position.index', $vault))
            ->assertOk()
            ->assertSeeInOrder(['Move First list down', 'Move Second list up'])
            ->assertDontSee('Move First list up')
            ->assertDontSee('Move Second list down');
    }

    #[Test]
    public function it_moves_a_list(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        SmartList::factory()->create(['vault_id' => $vault->id, 'position' => 1]);
        $second = SmartList::factory()->create(['vault_id' => $vault->id, 'position' => 2]);

        $this->actingAs($user)->put(route('smartLists.position.update', ['vault' => $vault, 'smartList' => $second]), ['position' => 1])
            ->assertRedirect();

        $this->assertSame(1, $second->refresh()->position);
    }

    #[Test]
    public function it_refuses_a_position_below_one(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id]);

        $this->actingAs($user)->put(route('smartLists.position.update', ['vault' => $vault, 'smartList' => $smartList]), ['position' => 0])
            ->assertSessionHasErrors('position');
    }
}
