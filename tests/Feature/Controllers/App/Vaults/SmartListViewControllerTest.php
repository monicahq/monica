<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\ContactListColumn;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SmartListViewControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_hides_the_columns_left_unticked(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id]);
        $shown = ContactListColumn::factory()->create(['vault_id' => $vault->id, 'position' => 1]);
        $hidden = ContactListColumn::factory()->create(['vault_id' => $vault->id, 'position' => 2]);

        $this->actingAs($user)->put(route('smartLists.view.update', ['vault' => $vault, 'smartList' => $smartList]), [
            'shown_column_ids' => [$shown->id],
            'sort' => 'added',
            'direction' => 'desc',
        ])
            ->assertRedirect(route('smartLists.show', ['vault' => $vault, 'smartList' => $smartList]))
            ->assertSessionHas('status', 'The list shows the columns you chose.');

        $this->assertSame([$hidden->id], $smartList->refresh()->hidden_column_ids);
    }

    #[Test]
    public function it_refuses_an_order_it_does_not_know(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id]);

        $this->actingAs($user)->put(route('smartLists.view.update', ['vault' => $vault, 'smartList' => $smartList]), ['sort' => 'beets'])
            ->assertSessionHasErrors('sort');
    }
}
