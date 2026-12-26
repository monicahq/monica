<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\Contact;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SmartListCountControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_counts_the_people_a_smart_list_gathers(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $this->contact($vault, 'Pam', favourite: true);
        $this->contact($vault, 'Angela', favourite: true);
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id]);

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/smart-lists/{$smartList->uuid}/count")
            ->assertOk()
            ->assertExactJson(['count' => 2]);
    }

    private function contact(Vault $vault, string $firstName, bool $favourite = false): Contact
    {
        return Contact::factory()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, 'first_name' => $firstName, 'is_favourite' => $favourite]);
    }

    /** @return array{0: User, 1: Vault} */
    private function vaultOfSomebody(): array
    {
        $user = User::factory()->create();

        return [$user, Vault::factory()->create(['account_id' => $user->account_id])];
    }
}
