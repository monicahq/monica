<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Enums\DefaultFieldEnum;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\Reminder;
use App\Models\ReminderOccurrence;
use App\Models\Task;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class VaultReminderOccurrenceControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int|string, mixed> */
    private array $jsonStructure = [
        'data' => [
            '*' => [
                'type',
                'id',
                'attributes' => ['reminder', 'name', 'group', 'entity', 'date', 'scheduled_for', 'category', 'answer', 'answered_at', 'cancelled_reason', 'subject' => ['type', 'id', 'name'], 'age'],
                'links' => ['reminder', 'answer'],
            ],
        ],
        'meta' => ['page', 'per_page', 'total'],
    ];

    #[Test]
    public function it_lists_the_dates_of_the_vault(): void
    {
        [$user, $vault, $pam] = $this->pamWithAVault();
        $reminder = Reminder::factory()->manual($pam, now()->subDays(3)->toDateString())->create(['timezone' => 'UTC']);
        $overdue = ReminderOccurrence::factory()->past()->create(['reminder_id' => $reminder->id]);

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminder-occurrences");

        $response->assertOk();
        $response->assertJsonStructure($this->jsonStructure);
        $response->assertJsonPath('data.0.id', $overdue->uuid);
        $response->assertJsonPath('data.0.attributes.category', 'overdue');
        $response->assertJsonPath('data.0.attributes.subject.name', 'Pam Beesly');
        $response->assertJsonPath('data.0.links.answer', route('api.v1.contacts.reminderOccurrences.answer.update', [$vault, $pam, $overdue->uuid]));
    }

    #[Test]
    public function it_names_the_record_a_date_is_about(): void
    {
        [$user, $vault, $pam] = $this->pamWithAVault();
        $animals = EntityType::factory()->create(['account_id' => $user->account_id]);
        $goat = Entity::factory()->create(['vault_id' => $vault->id, 'entity_type_id' => $animals->id, 'name' => 'Mose Junior']);
        $reminder = Reminder::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'remindable_type' => $goat->getMorphClass(),
            'remindable_id' => $goat->id,
            'timezone' => 'UTC',
        ]);
        ReminderOccurrence::factory()->past()->create(['reminder_id' => $reminder->id]);

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminder-occurrences");

        $response->assertOk();
        $response->assertJsonPath('data.0.attributes.entity', ['id' => $goat->uuid, 'name' => 'Mose Junior']);
        $response->assertJsonPath('data.0.attributes.group', null);
    }

    #[Test]
    public function it_lists_a_birthday_nobody_asked_to_be_reminded_of(): void
    {
        [$user, $vault, $pam] = $this->pamWithAVault();
        $field = Field::factory()->recurringDate()->create(['key' => DefaultFieldEnum::Birthday->value]);
        FieldValue::factory()->recurringDate(now()->addDays(2)->subYears(30)->toDateString())->create([
            'valuable_id' => $pam->id,
            'field_id' => $field->id,
        ]);

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminder-occurrences?kind=birthdays");

        $response->assertOk();
        $response->assertJsonPath('data.0.type', 'birthday');
        $response->assertJsonPath('data.0.id', null);
        $response->assertJsonPath('data.0.attributes.age', 30);
        $response->assertJsonPath('data.0.attributes.category', 'upcoming');
        $response->assertJsonPath('data.0.attributes.subject.id', $pam->uuid);
    }

    #[Test]
    public function it_lists_birthdays_without_a_query_per_contact(): void
    {
        [$user] = $this->pamWithAVault();
        $field = Field::factory()->recurringDate()->create(['key' => DefaultFieldEnum::Birthday->value]);

        Sanctum::actingAs($user);

        $queriesFor = function (int $birthdays) use ($user, $field): int {
            $vault = Vault::factory()->create(['account_id' => $user->account_id]);

            for ($index = 0; $index < $birthdays; $index++) {
                FieldValue::factory()->recurringDate(now()->addDays(2)->subYears(30)->toDateString())->create([
                    'valuable_id' => Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id])->id,
                    'field_id' => $field->id,
                ]);
            }

            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminder-occurrences?kind=birthdays")->assertJsonCount($birthdays, 'data');
            $count = count(DB::getQueryLog());
            DB::disableQueryLog();

            return $count;
        };

        $queriesFor(1);

        $this->assertSame($queriesFor(1), $queriesFor(25));
    }

    #[Test]
    public function it_refuses_what_it_does_not_know(): void
    {
        [$user, $vault] = $this->pamWithAVault();

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminder-occurrences?category=postponed&kind=anniversaries&days=366");

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['category', 'kind', 'days']);
    }

    #[Test]
    public function it_does_not_find_the_vault_of_another_account(): void
    {
        [, $vault] = $this->pamWithAVault();

        Sanctum::actingAs(User::factory()->create());

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminder-occurrences")->assertNotFound();
    }

    #[Test]
    public function it_names_a_task_and_says_where_to_answer(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $task = Task::factory()->create(['vault_id' => $vault->id, 'title' => 'Renew the passports']);
        $occurrence = ReminderOccurrence::factory()->today()->create(['reminder_id' => Reminder::factory()->manual($task, '2027-01-01')->create()->id]);

        Sanctum::actingAs($user, ['*']);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/reminder-occurrences")
            ->assertOk()
            ->assertJsonPath('data.0.attributes.subject', ['type' => 'task', 'id' => $task->uuid, 'name' => 'Renew the passports'])
            ->assertJsonPath('data.0.links.answer', route('api.v1.tasks.reminderOccurrences.answer.update', [$vault, $task, $occurrence->uuid]));
    }

    /** @return array{0: User, 1: Vault, 2: Contact} */
    private function pamWithAVault(): array
    {
        $user = User::factory()->create(['timezone' => 'UTC']);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $pam = Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'first_name' => 'Pam', 'last_name' => 'Beesly']);

        return [$user, $vault, $pam];
    }
}
