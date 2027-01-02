<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api\Possessions;

use App\Models\File;
use App\Models\Possession;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PossessionMainPhotoControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_makes_a_photo_the_main_one(): void
    {
        Queue::fake();

        $toby = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $toby->account_id]);
        $printer = Possession::factory()->create(['vault_id' => $vault->id]);
        $receipt = File::factory()->image()->create(['account_id' => $toby->account_id, 'vault_id' => $vault->id]);
        $front = File::factory()->image()->create(['account_id' => $toby->account_id, 'vault_id' => $vault->id]);
        $printer->photos()->attach($receipt, ['is_main' => true]);
        $printer->photos()->attach($front, ['is_main' => false]);

        Sanctum::actingAs($toby);

        $this->json('PUT', "/api/v1/vaults/{$vault->slug}/possessions/{$printer->uuid}/photos/{$front->uuid}/main")
            ->assertOk()
            ->assertJsonPath('data.0.id', $front->uuid)
            ->assertJsonPath('data.0.attributes.is_main', true)
            ->assertJsonPath('data.1.attributes.is_main', false);
    }

    #[Test]
    public function it_does_not_find_a_photo_of_another_possession(): void
    {
        $toby = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $toby->account_id]);
        $printer = Possession::factory()->create(['vault_id' => $vault->id]);
        $shredder = Possession::factory()->create(['vault_id' => $vault->id]);
        $photo = File::factory()->image()->create(['account_id' => $toby->account_id, 'vault_id' => $vault->id]);
        $shredder->photos()->attach($photo, ['is_main' => true]);

        Sanctum::actingAs($toby);

        $this->json('PUT', "/api/v1/vaults/{$vault->slug}/possessions/{$printer->uuid}/photos/{$photo->uuid}/main")->assertNotFound();
    }

    #[Test]
    public function it_does_not_find_a_possession_through_another_vault(): void
    {
        $toby = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $toby->account_id]);
        $annex = Vault::factory()->create(['account_id' => $toby->account_id]);
        $printer = Possession::factory()->create(['vault_id' => $vault->id]);
        $photo = File::factory()->image()->create(['account_id' => $toby->account_id, 'vault_id' => $vault->id]);
        $printer->photos()->attach($photo, ['is_main' => false]);

        Sanctum::actingAs($toby);

        $this->json('PUT', "/api/v1/vaults/{$annex->slug}/possessions/{$printer->uuid}/photos/{$photo->uuid}/main")->assertNotFound();
    }
}
