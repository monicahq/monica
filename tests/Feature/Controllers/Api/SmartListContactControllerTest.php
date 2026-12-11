<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Enums\ApiKeyScopeEnum;
use App\Enums\FieldTypeEnum;
use App\Helpers\FieldIdentity;
use App\Models\Contact;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

class SmartListContactControllerTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_people_a_smart_list_gathers(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $this->contact($vault, 'Pam', favourite: true);
        $this->contact($vault, 'Toby');
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id]);

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/smart-lists/{$smartList->uuid}/contacts");

        $response->assertOk();
        $response->assertJsonStructure(['data' => ['*' => ['type', 'id', 'attributes', 'links']], 'meta' => ['page', 'per_page', 'total']]);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('meta.total', 1);
    }

    #[Test]
    public function it_answers_conflict_for_a_list_on_hold(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'definition' => ['match' => 'all', 'conditions' => [['criterion' => 'beets']]]]);

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/smart-lists/{$smartList->uuid}/count")
            ->assertStatus(409)
            ->assertJsonStructure(['message', 'issues' => ['*' => ['path', 'kind', 'reason']]]);
    }

    #[Test]
    public function it_refuses_a_list_reading_a_sensitive_field_to_a_key_without_the_scope(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $section = $this->sectionVersionOf($this->sectionFor($user, 'Health'), [['key' => 'allergy', 'type' => FieldTypeEnum::Text, 'is_sensitive' => true]]);
        $this->versionOf($this->templateFor($user, 'Colleague'), [$section]);
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'definition' => ['match' => 'all', 'conditions' => [
            ['criterion' => 'field', 'operator' => 'is_not_empty', 'fields' => [FieldIdentity::of($section->fields->first())->toArray()]],
        ]]]);

        $this->withToken($user->createToken('Kevin’s script')->plainTextToken)
            ->json('GET', "/api/v1/vaults/{$vault->uuid}/smart-lists/{$smartList->uuid}/count")
            ->assertForbidden();

        $this->app['auth']->forgetGuards();

        $this->withToken($user->createToken('Dwight’s script', [ApiKeyScopeEnum::SensitiveFields->value])->plainTextToken)
            ->json('GET', "/api/v1/vaults/{$vault->uuid}/smart-lists/{$smartList->uuid}/count")
            ->assertOk();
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
