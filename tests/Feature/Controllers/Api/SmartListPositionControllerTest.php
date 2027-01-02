<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SmartListPositionControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_moves_a_smart_list(): void
    {
        Queue::fake();
        [$user, $vault] = $this->vaultOfSomebody();
        SmartList::factory()->create(['vault_id' => $vault->id, 'position' => 1]);
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'position' => 2]);
        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/smart-lists/{$smartList->uuid}/position", ['position' => 1])
            ->assertOk()
            ->assertJsonPath('data.attributes.position', 1);
    }

    #[Test]
    public function it_refuses_a_position_below_one(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id]);
        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/smart-lists/{$smartList->uuid}/position", ['position' => 0])
            ->assertJsonValidationErrors('position');
    }

    /** @return array{0: User, 1: Vault} */
    private function vaultOfSomebody(): array
    {
        $user = User::factory()->create();

        return [$user, Vault::factory()->create(['account_id' => $user->account_id])];
    }
}
