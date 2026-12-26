<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SmartListCriteriaControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_describes_what_a_condition_can_ask(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/smart-list-criteria");

        $response->assertOk();
        $response->assertJsonStructure(['criteria' => ['*' => ['id', 'label', 'operators']], 'fields', 'value_kinds', 'domains' => ['templates', 'groups', 'categories', 'relationship_types']]);
    }

    /** @return array{0: User, 1: Vault} */
    private function vaultOfSomebody(): array
    {
        $user = User::factory()->create();

        return [$user, Vault::factory()->create(['account_id' => $user->account_id])];
    }
}
