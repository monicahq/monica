<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Mcp;

use App\Enums\FieldTypeEnum;
use App\Enums\ValueListEnum;
use App\Models\Contact;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\Reminder;
use App\Models\SmartList;
use App\Models\TaskGeneration;
use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class McpSensitiveFieldsTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    #[Test]
    public function it_hides_a_sensitive_value_from_a_key_without_the_ability(): void
    {
        [$user, $vault, $lifeEvent] = $this->doctorVisit();

        $answer = $this->withToken($user->createToken('Dwight’s script')->plainTextToken)
            ->postJson('/mcp', $this->getLifeEvent($vault, $lifeEvent))
            ->assertOk();

        $this->assertNull($this->fields($answer->json('result.content.0.text'))[0]['value']);
        $this->assertTrue($this->fields($answer->json('result.content.0.text'))[0]['is_hidden']);
    }

    #[Test]
    public function it_shows_a_sensitive_value_to_a_key_holding_the_ability(): void
    {
        [$user, $vault, $lifeEvent] = $this->doctorVisit();

        $answer = $this->withToken($user->createToken('Dwight’s trusted script', ['sensitive-fields'])->plainTextToken)
            ->postJson('/mcp', $this->getLifeEvent($vault, $lifeEvent))
            ->assertOk();

        $this->assertSame('Vasectomy', $this->fields($answer->json('result.content.0.text'))[0]['value']);
        $this->assertFalse($this->fields($answer->json('result.content.0.text'))[0]['is_hidden']);
    }

    #[Test]
    public function it_shows_and_filters_by_a_category_held_in_a_sensitive_field_only_for_a_key_holding_the_ability(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $list = ValueList::factory()->supplied(ValueListEnum::ContactCategories)->create(['account_id' => $user->account_id]);
        $therapy = ValueListItem::factory()->create(['account_id' => $user->account_id, 'value_list_id' => $list->id, 'label' => 'In therapy']);
        $field = Field::factory()->create(['account_id' => $user->account_id, 'type' => FieldTypeEnum::Multiselect, 'value_list_id' => $list->id, 'is_sensitive' => true]);
        $michael = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael']);
        FieldValue::factory()->create(['valuable_id' => $michael->id, 'field_id' => $field->id, 'value_string' => null, 'value_list_item_ids' => [$therapy->id]]);

        $listContacts = fn (array $arguments): array => [
            'jsonrpc' => '2.0',
            'id' => 8,
            'method' => 'tools/call',
            'params' => ['name' => 'list-contacts', 'arguments' => ['vault' => $vault->uuid, ...$arguments]],
        ];

        $hidden = $this->withToken($user->createToken('Dwight’s script')->plainTextToken)
            ->postJson('/mcp', $listContacts(['categories' => [$therapy->id]]))
            ->assertOk();

        $this->assertSame([], json_decode($hidden->json('result.content.0.text'), true)['data']);

        $unfiltered = $this->withToken($user->createToken('Dwight’s other script')->plainTextToken)
            ->postJson('/mcp', $listContacts([]))
            ->assertOk();

        $this->assertSame([], json_decode($unfiltered->json('result.content.0.text'), true)['data'][0]['attributes']['categories']);

        $this->app['auth']->forgetGuards();

        $shown = $this->withToken($user->createToken('Dwight’s trusted script', ['sensitive-fields'])->plainTextToken)
            ->postJson('/mcp', $listContacts(['categories' => [$therapy->id]]))
            ->assertOk();

        $this->assertSame(
            [['id' => $therapy->id, 'label' => 'In therapy']],
            json_decode($shown->json('result.content.0.text'), true)['data'][0]['attributes']['categories'],
        );
    }

    #[Test]
    public function it_keeps_a_smart_list_reading_a_sensitive_field_and_says_so_to_a_key_without_the_ability(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $sectionVersion = $this->sectionVersionOf($this->sectionFor($user, 'Medical'), [['key' => 'diagnosis', 'type' => FieldTypeEnum::Text, 'is_sensitive' => true]]);
        $this->versionOf($this->templateFor($user, 'Friend'), [$sectionVersion]);
        $smartList = SmartList::factory()->create([
            'vault_id' => $vault->id,
            'definition' => ['match' => 'all', 'conditions' => [$this->fieldCondition($sectionVersion->fields->first(), 'contains', 'flu')]],
        ]);

        $answer = $this->withToken($user->createToken('Dwight’s script')->plainTextToken)
            ->postJson('/mcp', [
                'jsonrpc' => '2.0',
                'id' => 9,
                'method' => 'tools/call',
                'params' => ['name' => 'delete-smart-list', 'arguments' => ['vault' => $vault->uuid, 'smart_list' => $smartList->uuid]],
            ])
            ->assertOk();

        $this->assertTrue($answer->json('result.isError'));
        $this->assertModelExists($smartList);
    }

    #[Test]
    public function it_keeps_a_task_created_from_a_sensitive_date_from_a_key_without_the_ability(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $meredith = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $field = Field::factory()->recurringDate()->sensitive()->create(['account_id' => $user->account_id]);
        $value = FieldValue::factory()->recurringDate('2010-04-17')->create(['valuable_id' => $meredith->id, 'field_id' => $field->id]);
        $reminder = Reminder::factory()->create(['field_value_id' => $value->id]);
        $task = TaskGeneration::factory()->create(['reminder_id' => $reminder->id])->task;
        $calls = [
            ['get-task', ['task' => $task->uuid]],
            ['complete-task', ['task' => $task->uuid]],
            ['list-tasks', ['reminder' => $reminder->uuid]],
            ['set-reminder-task-generation', ['reminder' => $reminder->uuid, 'requires_action' => false]],
        ];

        foreach ([[[], true], [['sensitive-fields'], false]] as [$abilities, $isRefused]) {
            $this->app['auth']->forgetGuards();
            $this->withToken($user->createToken('Dwight’s script', $abilities ?: ['*'])->plainTextToken);

            foreach ($calls as [$name, $arguments]) {
                $answer = $this->postJson('/mcp', [
                    'jsonrpc' => '2.0',
                    'id' => 10,
                    'method' => 'tools/call',
                    'params' => ['name' => $name, 'arguments' => ['vault' => $vault->uuid, ...$arguments]],
                ])->assertOk();

                $this->assertSame($isRefused, $answer->json('result.isError') === true, $name);
            }

            $this->assertSame($isRefused ? 'pending' : 'completed', $task->refresh()->status->value);
        }
    }

    /** @return array{User, Vault, LifeEvent} */
    private function doctorVisit(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Jim']);
        $lifeEvent = LifeEvent::factory()->create(['vault_id' => $vault->id, 'happened_on' => '2026-03-01', 'title' => 'Doctor visit', 'participant_count' => 1]);
        LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_id' => $jim->id, 'position' => 0]);
        $field = Field::factory()->create(['account_id' => $user->account_id, 'type' => FieldTypeEnum::Text, 'label' => 'Diagnosis', 'is_sensitive' => true]);
        FieldValue::factory()->create([
            'valuable_type' => LifeEvent::class,
            'valuable_id' => $lifeEvent->id,
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'field_id' => $field->id,
            'value_string' => 'Vasectomy',
        ]);

        return [$user, $vault, $lifeEvent];
    }

    /** @return array<string, mixed> */
    private function getLifeEvent(Vault $vault, LifeEvent $lifeEvent): array
    {
        return [
            'jsonrpc' => '2.0',
            'id' => 7,
            'method' => 'tools/call',
            'params' => ['name' => 'get-life-event', 'arguments' => ['vault' => $vault->uuid, 'life_event' => $lifeEvent->uuid]],
        ];
    }

    /** @return list<array{value: mixed, is_hidden: bool}> */
    private function fields(string $json): array
    {
        return json_decode($json, true)['attributes']['fields'];
    }
}
