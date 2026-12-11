<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SmartListPreviewControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_previews_a_definition_and_reports_its_unfinished_conditions(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $this->contact($vault, 'Pam', favourite: true);

        Sanctum::actingAs($user);

        $response = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/smart-lists/preview", [
            'definition' => ['match' => 'all', 'conditions' => [['criterion' => 'favourite', 'operator' => 'is_true'], ['criterion' => 'name']]],
        ]);

        $response->assertOk();
        $response->assertJsonStructure(['count', 'issues', 'data', 'meta']);
        $response->assertJsonPath('count', 1);
        $response->assertJsonPath('issues.0.kind', 'incomplete');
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
