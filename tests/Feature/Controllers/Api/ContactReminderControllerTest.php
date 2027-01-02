<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactReminderControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int|string, mixed> */
    private array $jsonStructure = [
        'type',
        'id',
        'attributes' => [
            'name',
            'source',
            'starts_on',
            'field',
            'group',
            'cadence',
            'interval',
            'time',
            'timezone',
            'is_active',
            'inactive_reason',
            'next_date',
            'created_at',
        ],
        'links' => ['self'],
    ];

    #[Test]
    public function it_lists_the_reminders_about_a_contact(): void
    {
        [$user, $vault, $contact] = $this->michaelAndPam();
        Reminder::factory()->manual($contact, now()->addWeek()->toDateString())->create(['name' => 'Ask about the art school']);

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminders");

        $response->assertOk();
        $response->assertJsonStructure(['data' => ['*' => $this->jsonStructure], 'meta' => ['page', 'per_page', 'total']]);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.attributes.name', 'Ask about the art school');
        $response->assertJsonPath('meta.total', 1);
    }

    #[Test]
    public function it_does_not_find_a_contact_of_another_account(): void
    {
        $user = User::factory()->create();
        $contact = Contact::factory()->create();

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$contact->vault->uuid}/contacts/{$contact->uuid}/reminders")->assertNotFound();
    }

    #[Test]
    public function it_writes_a_reminder_about_a_contact(): void
    {
        [$user, $vault, $contact] = $this->michaelAndPam();

        Sanctum::actingAs($user);

        $response = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminders", [
            'name' => 'Ask about the art school',
            'starts_on' => now()->addWeek()->toDateString(),
            'cadence' => 'monthly',
            'time' => '09:00',
        ]);

        $response->assertCreated();
        $response->assertJsonStructure(['data' => $this->jsonStructure]);
        $response->assertJsonPath('data.attributes.source', 'manual');
        $this->assertDatabaseHas('reminders', ['remindable_id' => $contact->id, 'name' => 'Ask about the art school', 'source' => 'manual']);
    }

    #[Test]
    public function it_refuses_a_reminder_that_starts_in_the_past(): void
    {
        [$user, $vault, $contact] = $this->michaelAndPam();

        Sanctum::actingAs($user);

        $response = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminders", [
            'name' => 'Ask about the art school',
            'starts_on' => now()->subWeek()->toDateString(),
            'cadence' => 'once',
            'time' => '09:00',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['starts_on']);
    }

    #[Test]
    public function it_shows_one_reminder(): void
    {
        [$user, $vault, $contact] = $this->michaelAndPam();
        $reminder = Reminder::factory()->manual($contact, now()->addWeek()->toDateString())->create();

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminders/{$reminder->uuid}");

        $response->assertOk();
        $response->assertJsonStructure(['data' => $this->jsonStructure]);
        $response->assertJsonPath('data.id', $reminder->uuid);
    }

    #[Test]
    public function it_does_not_find_a_reminder_about_another_contact_of_the_vault(): void
    {
        [$user, $vault, $pam] = $this->michaelAndPam();
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Jim']);
        $reminder = Reminder::factory()->manual($jim, now()->addWeek()->toDateString())->create();

        Sanctum::actingAs($user);

        $url = "/api/v1/vaults/{$vault->uuid}/contacts/{$pam->uuid}/reminders/{$reminder->uuid}";

        $this->json('GET', $url)->assertNotFound();
        $this->json('DELETE', $url)->assertNotFound();
        $this->assertModelExists($reminder);
    }

    #[Test]
    public function it_changes_a_reminder(): void
    {
        [$user, $vault, $contact] = $this->michaelAndPam();
        $reminder = Reminder::factory()->manual($contact, now()->addWeek()->toDateString())->create(['frequency_interval' => 3]);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminders/{$reminder->uuid}", [
            'name' => 'Congratulate her on the gallery',
            'cadence' => 'yearly',
            'time' => '10:00',
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.attributes.name', 'Congratulate her on the gallery');
        $this->assertDatabaseHas('reminders', ['id' => $reminder->id, 'name' => 'Congratulate her on the gallery', 'cadence' => 'yearly', 'frequency_interval' => 3]);
    }

    #[Test]
    public function it_keeps_what_is_left_out_of_an_update(): void
    {
        [$user, $vault, $contact] = $this->michaelAndPam();
        $reminder = Reminder::factory()->manual($contact, now()->addWeek()->toDateString())->create([
            'name' => 'Ask about the art school',
            'cadence' => 'monthly',
            'frequency_interval' => 3,
            'time_of_day' => '09:00:00',
        ]);

        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminders/{$reminder->uuid}", [
            'time' => '10:00',
        ])->assertOk();

        $this->assertDatabaseHas('reminders', ['id' => $reminder->id, 'name' => 'Ask about the art school', 'cadence' => 'monthly', 'frequency_interval' => 3]);
        $this->assertSame('10:00', mb_substr($reminder->refresh()->time_of_day, 0, 5));
    }

    #[Test]
    public function it_refuses_a_name_sent_as_null(): void
    {
        [$user, $vault, $contact] = $this->michaelAndPam();
        $reminder = Reminder::factory()->manual($contact, now()->addWeek()->toDateString())->create(['name' => 'Ask about the art school']);

        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminders/{$reminder->uuid}", [
            'name' => null,
        ])->assertUnprocessable()->assertJsonValidationErrors(['name']);

        $this->assertDatabaseHas('reminders', ['id' => $reminder->id, 'name' => 'Ask about the art school']);
    }

    #[Test]
    public function it_deletes_a_reminder(): void
    {
        [$user, $vault, $contact] = $this->michaelAndPam();
        $reminder = Reminder::factory()->manual($contact, now()->addWeek()->toDateString())->create();

        Sanctum::actingAs($user);

        $this->json('DELETE', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminders/{$reminder->uuid}")->assertNoContent();

        $this->assertSoftDeleted($reminder);
    }

    #[Test]
    public function it_does_not_find_a_reminder_reading_a_sensitive_field(): void
    {
        [$user, $vault, $contact] = $this->michaelAndPam();
        $reminder = $this->soberSince($contact);
        $url = "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminders";

        Sanctum::actingAs($user);

        $this->json('GET', $url)->assertOk()->assertJsonCount(0, 'data')->assertJsonPath('meta.total', 0);
        $this->json('GET', "{$url}/{$reminder->uuid}")->assertNotFound();
        $this->json('PUT', "{$url}/{$reminder->uuid}", ['time' => '10:00'])->assertNotFound();
        $this->json('DELETE', "{$url}/{$reminder->uuid}")->assertNotFound();
        $this->assertNotSoftDeleted($reminder);
    }

    #[Test]
    public function it_shows_a_reminder_reading_a_sensitive_field_to_a_key_with_the_scope(): void
    {
        [$user, $vault, $contact] = $this->michaelAndPam();
        $reminder = $this->soberSince($contact);
        $url = "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminders";

        $this->withToken($user->createToken('Dwight’s script', ['sensitive-fields'])->plainTextToken);

        $this->json('GET', $url)->assertOk()->assertJsonPath('data.0.attributes.field.label', 'Sober since');
        $this->json('GET', "{$url}/{$reminder->uuid}")->assertOk()->assertJsonPath('data.id', $reminder->uuid);
    }

    /** @return array{0: User, 1: Vault, 2: Contact} */
    private function michaelAndPam(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'first_name' => 'Pam']);

        return [$user, $vault, $contact];
    }

    private function soberSince(Contact $contact): Reminder
    {
        $field = Field::factory()->recurringDate()->sensitive()->create(['account_id' => $contact->account_id, 'label' => 'Sober since']);
        $value = FieldValue::factory()->recurringDate('2010-04-17')->create(['valuable_id' => $contact->id, 'field_id' => $field->id]);

        return Reminder::factory()->create(['field_value_id' => $value->id, 'name' => 'Sober since — Meredith Palmer', 'timezone' => 'UTC']);
    }
}
