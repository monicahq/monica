<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\ContactListColumn;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SmartListViewControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_changes_the_order_of_a_list_hiding_a_column_the_vault_no_longer_has(): void
    {
        Queue::fake();
        [$user, $vault] = $this->vaultOfSomebody();
        $kept = ContactListColumn::factory()->create(['vault_id' => $vault->id]);
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'hidden_column_ids' => [$kept->id, $kept->id + 1]]);
        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/smart-lists/{$smartList->uuid}/view", ['sort' => 'added'])
            ->assertOk()
            ->assertJsonPath('data.attributes.hidden_column_ids', [$kept->id]);
    }

    #[Test]
    public function it_saves_the_view_of_a_smart_list(): void
    {
        Queue::fake();
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id]);
        $column = ContactListColumn::factory()->create(['vault_id' => $vault->id]);
        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/smart-lists/{$smartList->uuid}/view", ['sort' => 'added', 'hidden_column_ids' => [$column->id]])
            ->assertOk()
            ->assertJsonPath('data.attributes.sort', 'added')
            ->assertJsonPath('data.attributes.hidden_column_ids', [$column->id]);
    }

    /** @return array{0: User, 1: Vault} */
    private function vaultOfSomebody(): array
    {
        $user = User::factory()->create();

        return [$user, Vault::factory()->create(['account_id' => $user->account_id])];
    }
}
