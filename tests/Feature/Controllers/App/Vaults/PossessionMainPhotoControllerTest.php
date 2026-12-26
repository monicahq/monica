<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\File;
use App\Models\Possession;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PossessionMainPhotoControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_makes_a_photo_the_main_one(): void
    {
        Queue::fake();

        [$oscar, $vault, $machine, $receipt, $front] = $this->espressoMachine();

        $this->actingAs($oscar)->put(route('possessions.photos.main.update', [$vault, $machine, $front]))
            ->assertRedirect(route('possessions.show', [$vault, $machine]))
            ->assertSessionHas('status', 'It is the main photo now.');

        $this->assertDatabaseHas('possession_file', ['file_id' => $front->id, 'is_main' => true]);
        $this->assertDatabaseHas('possession_file', ['file_id' => $receipt->id, 'is_main' => false]);
    }

    #[Test]
    public function it_does_not_reach_a_photo_through_another_vault(): void
    {
        [$oscar, , $machine, , $front] = $this->espressoMachine();
        $annex = Vault::factory()->create(['account_id' => $oscar->account_id]);

        $this->actingAs($oscar)->put(route('possessions.photos.main.update', [$annex, $machine, $front]))->assertNotFound();
    }

    /** @return array{0: User, 1: Vault, 2: Possession, 3: File, 4: File} */
    private function espressoMachine(): array
    {
        $oscar = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $oscar->account_id]);
        $machine = Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Espresso machine']);
        $receipt = File::factory()->image()->create(['account_id' => $oscar->account_id, 'vault_id' => $vault->id]);
        $front = File::factory()->image()->create(['account_id' => $oscar->account_id, 'vault_id' => $vault->id]);
        $machine->photos()->attach($receipt, ['is_main' => true]);
        $machine->photos()->attach($front, ['is_main' => false]);

        return [$oscar, $vault, $machine, $receipt, $front];
    }
}
