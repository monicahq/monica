<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\Contact;
use App\Models\ContactDuplicateCandidate;
use App\Models\Field;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactDuplicateControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'data' => [
            [
                'type',
                'id',
                'attributes' => [
                    'contact_id',
                    'other_contact_id',
                    'contact_name',
                    'other_contact_name',
                    'score',
                    'reasons',
                    'dismissed_at',
                    'computed_at',
                ],
            ],
        ],
    ];

    #[Test]
    public function it_lists_the_pairs_of_a_vault(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $candidate = $this->candidateIn($vault);

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/duplicates");

        $response->assertOk();
        $response->assertJsonStructure($this->jsonStructure);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.attributes.contact_id', $candidate->contact->uuid);
        $response->assertJsonPath('data.0.attributes.score', 70);
    }

    #[Test]
    public function it_puts_the_strongest_resemblance_first(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $this->candidateIn($vault, score: 61);
        $strongest = $this->candidateIn($vault, score: 98);

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/duplicates");

        $response->assertJsonPath('data.0.id', (string) $strongest->id);
    }

    #[Test]
    public function it_leaves_out_a_pair_somebody_ruled_out(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $candidate = $this->candidateIn($vault);
        $candidate->dismissed_at = now();
        $candidate->save();

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/duplicates")->assertJsonCount(0, 'data');
    }

    #[Test]
    public function it_leaves_out_a_pair_one_of_whose_contacts_is_gone(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $candidate = $this->candidateIn($vault);
        $candidate->otherContact->delete();

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/duplicates")->assertJsonCount(0, 'data');
    }

    #[Test]
    public function it_does_not_dismiss_a_pair_one_of_whose_contacts_is_gone(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $candidate = $this->candidateIn($vault);
        $candidate->otherContact->delete();

        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/duplicates/{$candidate->id}/dismissal")
            ->assertNotFound();
    }

    #[Test]
    public function it_dismisses_a_pair(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $candidate = $this->candidateIn($vault);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/duplicates/{$candidate->id}/dismissal");

        $response->assertOk();
        $response->assertJsonPath('data.attributes.contact_id', $candidate->contact->uuid);
        $this->assertInstanceOf(CarbonImmutable::class, $candidate->fresh()->dismissed_at);
    }

    #[Test]
    public function it_does_not_find_a_pair_of_another_vault(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $elsewhere = Vault::factory()->create(['account_id' => $user->account_id]);
        $candidate = $this->candidateIn($elsewhere);

        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/duplicates/{$candidate->id}/dismissal")
            ->assertNotFound();
    }

    #[Test]
    public function it_does_not_find_a_vault_of_another_account(): void
    {
        $user = User::factory()->create();
        $stranger = Vault::factory()->create();
        $this->candidateIn($stranger);

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$stranger->uuid}/duplicates")->assertNotFound();
    }

    #[Test]
    public function it_holds_back_a_shared_value_of_a_sensitive_field(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $candidate = $this->candidateIn($vault);
        $candidate->update(['reasons' => [
            ['kind' => 'field', 'field_key' => 'private_email', 'value' => 'bigtuna@dundermifflin.com'],
            ['kind' => 'field', 'field_key' => 'email', 'value' => 'jim@dundermifflin.com'],
            ['kind' => 'name'],
        ]]);
        Field::factory()->sensitive()->create(['account_id' => $user->account_id, 'key' => 'private_email']);
        Field::factory()->create(['account_id' => $user->account_id, 'key' => 'email']);
        Field::factory()->sensitive()->create(['key' => 'email']);
        $reasons = [
            ['kind' => 'field', 'field_key' => 'private_email', 'value' => null],
            ['kind' => 'field', 'field_key' => 'email', 'value' => 'jim@dundermifflin.com'],
            ['kind' => 'name'],
        ];

        Sanctum::actingAs($user);

        $listed = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/duplicates")->assertOk();
        $dismissed = $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/duplicates/{$candidate->id}/dismissal")->assertOk();

        $this->assertEquals($reasons, $listed->json('data.0.attributes.reasons'));
        $this->assertEquals($reasons, $dismissed->json('data.attributes.reasons'));
    }

    #[Test]
    public function it_gives_a_shared_sensitive_value_to_a_key_with_the_scope(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $this->candidateIn($vault)->update(['reasons' => [['kind' => 'field', 'field_key' => 'private_email', 'value' => 'bigtuna@dundermifflin.com']]]);
        Field::factory()->sensitive()->create(['account_id' => $user->account_id, 'key' => 'private_email']);

        $this->withToken($user->createToken('Dwight’s script', ['sensitive-fields'])->plainTextToken);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/duplicates")
            ->assertOk()
            ->assertJsonPath('data.0.attributes.reasons.0.value', 'bigtuna@dundermifflin.com');
    }

    private function candidateIn(Vault $vault, int $score = 70): ContactDuplicateCandidate
    {
        $one = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Jim', 'last_name' => 'Halpert']);
        $two = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Jimmy', 'last_name' => 'Halpert']);

        return ContactDuplicateCandidate::factory()->create([
            'contact_id' => min($one->id, $two->id),
            'other_contact_id' => max($one->id, $two->id),
            'score' => $score,
        ]);
    }
}
