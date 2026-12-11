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
use Laravel\Pennant\Feature;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SmartListControllerTest extends TestCase
{
    use RefreshDatabase;

    private const array FAVOURITES = ['match' => 'all', 'conditions' => [['criterion' => 'favourite', 'operator' => 'is_true']]];

    private array $jsonStructure = [
        'type',
        'id',
        'attributes' => [
            'name',
            'description',
            'icon',
            'colour',
            'position',
            'template_ids',
            'definition',
            'sort',
            'direction',
            'hidden_column_ids',
            'issues',
            'created_at',
            'updated_at',
        ],
        'links' => ['self', 'web'],
    ];

    #[Test]
    public function it_lists_the_smart_lists_of_the_vault_in_their_order(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'Second', 'position' => 2]);
        SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'First', 'position' => 1]);
        SmartList::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/smart-lists");

        $response->assertOk();
        $response->assertJsonStructure(['data' => ['*' => $this->jsonStructure]]);
        $response->assertJsonCount(2, 'data');
        $response->assertJsonPath('data.0.attributes.name', 'First');
    }

    #[Test]
    public function it_shows_a_smart_list(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club']);

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/smart-lists/{$smartList->uuid}");

        $response->assertOk();
        $response->assertJsonStructure(['data' => $this->jsonStructure]);
        $response->assertJsonPath('data.attributes.name', 'Finer things club');
    }

    #[Test]
    public function it_returns_not_found_for_a_smart_list_from_another_account(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create();

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/smart-lists/{$smartList->uuid}")->assertNotFound();
    }

    #[Test]
    public function it_creates_a_smart_list(): void
    {
        Queue::fake();
        [$user, $vault] = $this->vaultOfSomebody();

        Sanctum::actingAs($user);

        $response = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/smart-lists", [
            'name' => 'Finer things club',
            'definition' => self::FAVOURITES,
        ]);

        $response->assertCreated();
        $response->assertJsonStructure(['data' => $this->jsonStructure]);
        $response->assertJsonPath('data.attributes.template_ids', null);
        $response->assertJsonPath('data.attributes.issues', []);
    }

    #[Test]
    public function it_refuses_a_definition_with_every_problem_where_it_stands(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();

        Sanctum::actingAs($user);

        $response = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/smart-lists", [
            'name' => 'Finer things club',
            'definition' => ['match' => 'all', 'conditions' => [['criterion' => 'favourite', 'operator' => 'is_true'], ['criterion' => 'beets', 'operator' => 'is']]],
        ]);

        $response->assertUnprocessable();
        $response->assertJsonPath('errors.definition.0.path', [1]);
        $response->assertJsonPath('errors.definition.0.kind', 'invalid');
    }

    #[Test]
    public function it_validates_the_name_when_creating_a_smart_list(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();

        Sanctum::actingAs($user);

        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/smart-lists", ['definition' => self::FAVOURITES])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    #[Test]
    public function it_updates_a_smart_list_and_keeps_what_is_left_out(): void
    {
        Queue::fake();
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club', 'description' => 'Books and art']);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/smart-lists/{$smartList->uuid}", ['name' => 'Party planning committee']);

        $response->assertOk();
        $response->assertJsonStructure(['data' => $this->jsonStructure]);
        $response->assertJsonPath('data.attributes.name', 'Party planning committee');
        $response->assertJsonPath('data.attributes.description', 'Books and art');
    }

    #[Test]
    public function it_deletes_a_smart_list(): void
    {
        Queue::fake();
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id]);

        Sanctum::actingAs($user);

        $this->json('DELETE', "/api/v1/vaults/{$vault->uuid}/smart-lists/{$smartList->uuid}")->assertNoContent();

        $this->assertModelMissing($smartList);
    }

    #[Test]
    public function it_answers_not_found_while_smart_lists_are_off(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $user->account->features()->deactivate('smart-lists');
        Feature::flushCache();

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/smart-lists")->assertNotFound();
    }

    /** @return array{0: User, 1: Vault} */
    private function vaultOfSomebody(): array
    {
        $user = User::factory()->create();

        return [$user, Vault::factory()->create(['account_id' => $user->account_id])];
    }
}
