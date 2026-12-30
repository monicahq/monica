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
use App\Models\ReminderOccurrence;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactReminderOccurrenceControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int|string, mixed> */
    private array $jsonStructure = [
        'type',
        'id',
        'attributes' => ['reminder', 'name', 'date', 'scheduled_for', 'category', 'answer', 'answered_at', 'cancelled_reason'],
        'links' => ['reminder'],
    ];

    #[Test]
    public function it_lists_the_answered_dates_in_the_history(): void
    {
        [$user, $vault, $contact, $reminder] = $this->pamWithAReminder();
        ReminderOccurrence::factory()->past()->create(['reminder_id' => $reminder->id]);
        $answered = ReminderOccurrence::factory()->daysFromNow(-40)->forgotten()->create(['reminder_id' => $reminder->id]);

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminder-occurrences?category=history");

        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.id', $answered->uuid);
        $response->assertJsonPath('data.0.attributes.answer', 'forgotten');
        $response->assertJsonPath('data.0.attributes.category', null);
    }

    #[Test]
    public function it_refuses_a_category_it_does_not_know(): void
    {
        [$user, $vault, $contact] = $this->pamWithAReminder();

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminder-occurrences?category=postponed");

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['category']);
    }

    #[Test]
    public function it_leaves_out_the_dates_of_a_reminder_reading_a_sensitive_field(): void
    {
        [$user, $vault, $contact, $manual] = $this->pamWithAReminder();
        $shown = ReminderOccurrence::factory()->past()->create(['reminder_id' => $manual->id]);
        $hidden = $this->soberSince($contact);
        ReminderOccurrence::factory()->past()->create(['reminder_id' => $hidden->id]);
        ReminderOccurrence::factory()->daysFromNow(-40)->remembered()->create(['reminder_id' => $hidden->id]);
        $url = "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminder-occurrences";

        Sanctum::actingAs($user);

        $this->json('GET', $url)->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $shown->uuid);
        $this->json('GET', "{$url}?category=overdue")->assertJsonCount(1, 'data');
        $this->json('GET', "{$url}?category=upcoming")->assertJsonCount(1, 'data')->assertJsonPath('data.0.attributes.reminder', $manual->uuid);
        $this->json('GET', "{$url}?category=history")->assertJsonCount(0, 'data');
    }

    #[Test]
    public function it_lists_the_dates_of_a_sensitive_field_for_a_key_with_the_scope(): void
    {
        [$user, $vault, $contact] = $this->pamWithAReminder();
        $date = ReminderOccurrence::factory()->past()->create(['reminder_id' => $this->soberSince($contact)->id]);

        $this->withToken($user->createToken('Dwight’s script', ['sensitive-fields'])->plainTextToken);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/contacts/{$contact->uuid}/reminder-occurrences")
            ->assertOk()
            ->assertJsonPath('data.0.id', $date->uuid);
    }

    /** @return array{0: User, 1: Vault, 2: Contact, 3: Reminder} */
    private function pamWithAReminder(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $contact = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'first_name' => 'Pam']);
        $reminder = Reminder::factory()->manual($contact, now()->addWeek()->toDateString())->create(['timezone' => 'UTC']);

        return [$user, $vault, $contact, $reminder];
    }

    private function soberSince(Contact $contact): Reminder
    {
        $field = Field::factory()->recurringDate()->sensitive()->create(['account_id' => $contact->account_id, 'label' => 'Sober since']);
        $value = FieldValue::factory()->recurringDate('2010-04-17')->create(['valuable_id' => $contact->id, 'field_id' => $field->id]);

        return Reminder::factory()->create(['field_value_id' => $value->id, 'name' => 'Sober since — Meredith Palmer', 'timezone' => 'UTC']);
    }
}
