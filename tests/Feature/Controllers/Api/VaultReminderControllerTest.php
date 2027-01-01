<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\Contact;
use App\Models\Entity;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Group;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Pennant\Feature;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class VaultReminderControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int|string, mixed> */
    private array $jsonStructure = [
        'type',
        'id',
        'attributes' => ['name', 'contact', 'entity', 'group', 'next_date'],
        'links' => ['self'],
    ];

    #[Test]
    public function it_lists_every_reminder_of_the_vault_whatever_its_date(): void
    {
        [$user, $vault] = $this->dunderMifflin();

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminders");

        $response->assertOk();
        $response->assertJsonStructure(['data' => ['*' => $this->jsonStructure], 'meta' => ['page', 'per_page', 'total']]);
        $response->assertJsonPath('meta.total', 2);
        $response->assertJsonPath('data.0.attributes.name', 'Pam’s birthday');
        $response->assertJsonPath('data.0.attributes.contact.name', 'Pam');
        $response->assertJsonPath('data.1.attributes.name', 'Book the conference room');
    }

    #[Test]
    public function it_lists_only_the_reminders_about_one_kind_of_record(): void
    {
        [$user, $vault] = $this->dunderMifflin();

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminders", ['about' => 'group']);

        $response->assertOk();
        $response->assertJsonPath('meta.total', 1);
        $response->assertJsonPath('data.0.attributes.name', 'Book the conference room');
    }

    #[Test]
    public function it_leaves_out_group_reminders_while_groups_are_switched_off(): void
    {
        [$user, $vault] = $this->dunderMifflin();
        $user->account->features()->deactivate('groups');
        Feature::flushCache();

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminders");

        $response->assertOk();
        $response->assertJsonPath('meta.total', 1);
        $response->assertJsonPath('data.0.attributes.name', 'Pam’s birthday');
    }

    #[Test]
    public function it_leaves_out_the_reminders_of_another_vault(): void
    {
        [$user, $vault] = $this->dunderMifflin();
        $elsewhere = Vault::factory()->create(['account_id' => $user->account_id]);
        $toby = Contact::factory()->create(['vault_id' => $elsewhere->id, 'account_id' => $user->account_id, 'first_name' => 'Toby']);
        Reminder::factory()->manual($toby, now()->addMonth()->toDateString())->create(['name' => 'Toby leaves for Costa Rica']);

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminders")
            ->assertOk()
            ->assertJsonPath('meta.total', 2)
            ->assertDontSee('Toby leaves for Costa Rica');
    }

    #[Test]
    public function it_lists_the_reminders_about_a_record_and_names_the_record(): void
    {
        [$user, $vault] = $this->dunderMifflin();
        $goat = Entity::factory()->create(['vault_id' => $vault->id, 'name' => 'Mose Junior']);
        Reminder::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'remindable_type' => $goat->getMorphClass(),
            'remindable_id' => $goat->id,
            'name' => 'Goat cake',
        ]);

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminders")
            ->assertOk()
            ->assertJsonPath('meta.total', 3);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminders", ['about' => 'entity'])
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.attributes.entity.id', $goat->uuid)
            ->assertJsonPath('data.0.attributes.entity.name', 'Mose Junior')
            ->assertJsonPath('data.0.attributes.contact', null)
            ->assertJsonPath('data.0.links.self', null);
    }

    #[Test]
    public function it_refuses_an_unknown_kind_of_record(): void
    {
        [$user, $vault] = $this->dunderMifflin();

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminders", ['about' => 'branch'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['about']);
    }

    #[Test]
    public function it_does_not_find_a_vault_of_another_account(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create();

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminders")->assertNotFound();
    }

    #[Test]
    public function it_names_a_reminder_reading_a_sensitive_field_only_to_a_key_with_the_scope(): void
    {
        [$user, $vault] = $this->dunderMifflin();
        $field = Field::factory()->recurringDate()->sensitive()->create(['account_id' => $user->account_id]);
        $meredith = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);
        $value = FieldValue::factory()->recurringDate('2010-04-17')->create(['valuable_id' => $meredith->id, 'field_id' => $field->id]);
        Reminder::factory()->create(['field_value_id' => $value->id, 'name' => 'Sober since — Meredith Palmer']);
        $url = "/api/v1/vaults/{$vault->uuid}/reminders";

        $this->withToken($user->createToken('Dwight’s phone')->plainTextToken);
        $this->json('GET', $url)->assertOk()->assertJsonPath('meta.total', 2)->assertDontSee('Sober since');

        $this->app['auth']->forgetGuards();
        $this->withToken($user->createToken('Dwight’s script', ['sensitive-fields'])->plainTextToken);
        $this->json('GET', $url)->assertOk()->assertJsonPath('meta.total', 3)->assertSee('Sober since');
    }

    #[Test]
    public function it_lists_the_reminders_about_tasks(): void
    {
        [$user, $vault] = $this->dunderMifflin();
        $task = Task::factory()->create(['vault_id' => $vault->id, 'title' => 'Plan the party']);
        Reminder::factory()->manual($task, '2030-02-10')->create(['name' => 'Order the cake']);

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminders")->assertOk()->assertJsonPath('meta.total', 3);
        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminders", ['about' => 'task'])
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.attributes.task.name', 'Plan the party');
    }

    /** @return array{0: User, 1: Vault} */
    private function dunderMifflin(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $pam = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'first_name' => 'Pam', 'last_name' => null]);
        $party = Group::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'name' => 'Party Planning Committee']);

        Reminder::factory()->manual($pam, now()->addMonths(3)->toDateString())->create(['name' => 'Pam’s birthday']);
        Reminder::factory()->manual($party, now()->addMonths(2)->toDateString())->create(['name' => 'Book the conference room']);

        return [$user, $vault];
    }
}
