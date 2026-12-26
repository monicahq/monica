<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\Location;
use App\Models\Possession;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PossessionLocationControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_what_is_kept_at_a_location(): void
    {
        [$user, $vault] = $this->scranton();
        $office = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Office']);
        Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Paper shredder', 'current_location_id' => $office->id]);
        Possession::factory()->create(['vault_id' => $vault->id, 'name' => 'Beet cart']);

        $this->actingAs($user)->get(route('possessions.locations.show', ['vault' => $vault, 'location' => $office]))
            ->assertStatus(200)
            ->assertSee('Paper shredder')
            ->assertDontSee('Beet cart')
            ->assertSeeInOrder(['aria-label="Locations"', 'aria-current="page"', 'Office'], escape: false);
    }

    #[Test]
    public function it_moves_between_locations_without_reloading_the_page(): void
    {
        [$user, $vault] = $this->scranton();
        $office = Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Office']);
        Location::factory()->create(['account_id' => $user->account_id, 'name' => 'Warehouse']);
        Possession::factory()->create(['vault_id' => $vault->id, 'current_location_id' => $office->id]);

        $url = route('possessions.locations.show', ['vault' => $vault, 'location' => $office]);

        $response = $this->actingAs($user)->get($url);

        $response->assertStatus(200)
            ->assertSee('id="possessions-browser" x-merge="replace"', escape: false);
        $current = preg_quote($url, '/');

        $this->assertMatchesRegularExpression("/href=\"{$current}\" x-target\\.push=\"possessions-browser\"\\s+aria-current=\"page\" x-autofocus/", $response->getContent());
        $this->assertSame(1, substr_count($response->getContent(), 'x-autofocus'));
        $this->assertSame(3, substr_count($response->getContent(), 'x-target.push="possessions-browser"'));
    }

    /** @return array{0: User, 1: Vault} */
    private function scranton(): array
    {
        $user = User::factory()->create();

        return [$user, Vault::factory()->create(['account_id' => $user->account_id])];
    }
}
