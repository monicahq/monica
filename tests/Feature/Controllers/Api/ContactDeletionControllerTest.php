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
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactDeletionControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $jsonStructure = [
        'data' => [
            'type',
            'attributes' => [
                'deleted',
                'kept',
                'missing',
            ],
        ],
    ];

    #[Test]
    public function it_deletes_the_people_given_and_says_who_was_kept(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $me = Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $todd = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        Sanctum::actingAs($user);

        $this->json('DELETE', "/api/v1/vaults/{$vault->uuid}/contacts", ['contacts' => [$todd->uuid, $me->uuid]])
            ->assertOk()
            ->assertJsonStructure($this->jsonStructure)
            ->assertJsonPath('data.attributes.deleted', [$todd->uuid])
            ->assertJsonPath('data.attributes.kept.0.contact', $me->uuid);

        $this->assertSoftDeleted($todd);
        $this->assertNotSoftDeleted($me);
    }

    #[Test]
    public function it_deletes_the_others_when_a_person_given_is_already_deleted(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $creed = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $creed->delete();
        $todd = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);

        Sanctum::actingAs($user);

        $this->json('DELETE', "/api/v1/vaults/{$vault->uuid}/contacts", ['contacts' => [$creed->uuid, $todd->uuid]])
            ->assertOk()
            ->assertJsonPath('data.attributes.deleted', [$todd->uuid])
            ->assertJsonPath('data.attributes.kept', []);
    }

    #[Test]
    public function it_refuses_more_than_five_hundred_people(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $uuids = array_map(fn (): string => (string) Str::uuid(), range(1, 501));

        Sanctum::actingAs($user);

        $this->json('DELETE', "/api/v1/vaults/{$vault->uuid}/contacts", ['contacts' => $uuids])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('contacts');
    }

    #[Test]
    public function it_deletes_the_others_and_reports_the_people_it_does_not_find_in_the_vault(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $scranton = Vault::factory()->create(['account_id' => $user->account_id]);
        $stamford = Vault::factory()->create(['account_id' => $user->account_id]);
        $karen = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $stamford->id]);
        $todd = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $scranton->id]);
        $unknown = (string) Str::uuid();

        Sanctum::actingAs($user);

        $this->json('DELETE', "/api/v1/vaults/{$scranton->uuid}/contacts", ['contacts' => [$karen->uuid, $todd->uuid, $unknown, $karen->uuid]])
            ->assertOk()
            ->assertJsonStructure($this->jsonStructure)
            ->assertJsonPath('data.attributes.deleted', [$todd->uuid])
            ->assertJsonPath('data.attributes.missing', [$karen->uuid, $unknown]);

        $this->assertSoftDeleted($todd);
        $this->assertNotSoftDeleted($karen);
    }

    #[Test]
    public function it_answers_ok_with_nothing_deleted_when_every_person_is_unknown(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $unknown = (string) Str::uuid();

        Sanctum::actingAs($user);

        $this->json('DELETE', "/api/v1/vaults/{$vault->uuid}/contacts", ['contacts' => [$unknown]])
            ->assertOk()
            ->assertJsonPath('data.attributes.deleted', [])
            ->assertJsonPath('data.attributes.missing', [$unknown]);
    }

    #[Test]
    public function it_does_not_find_a_vault_of_another_account(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create();
        $contact = Contact::factory()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id]);

        Sanctum::actingAs($user);

        $this->json('DELETE', "/api/v1/vaults/{$vault->uuid}/contacts", ['contacts' => [$contact->uuid]])
            ->assertNotFound();
    }
}
