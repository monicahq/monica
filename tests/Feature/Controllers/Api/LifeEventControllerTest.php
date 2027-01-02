<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\Api;

use App\Actions\CreateLifeEvent;
use App\Enums\FieldTypeEnum;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\EntityType;
use App\Models\Field;
use App\Models\FieldValue;
use App\Models\FieldValueRow;
use App\Models\Group;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\LifeEventType;
use App\Models\SectionVersion;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LifeEventControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int|string, mixed> */
    private array $jsonStructure = [
        'type',
        'id',
        'attributes' => [
            'name',
            'title',
            'life_event_type' => ['id', 'name'],
            'group',
            'happened_on',
            'date_precision',
            'ended_on',
            'happened_at_time',
            'timezone',
            'duration_in_minutes',
            'narrative',
            'location',
            'user_was_there',
            'is_in_person',
            'participants',
            'entity_participants',
            'fields',
            'created_from',
            'deleted_at',
            'created_at',
            'updated_at',
        ],
        'links' => ['self', 'web'],
    ];

    #[Test]
    public function it_lists_the_life_events_of_a_vault_most_recent_first(): void
    {
        [$user, $vault, $jim, $pam] = $this->office();
        $this->lifeEventOn($vault, '2026-03-01', [$jim], 'Basketball game');
        $this->lifeEventOn($vault, '2026-05-01', [$pam], 'Art show');
        $this->lifeEventOn($vault, '2026-04-01', [$jim], 'Office Olympics')->delete();

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events");

        $response->assertOk();
        $response->assertJsonStructure(['data' => ['*' => $this->jsonStructure], 'meta' => ['page', 'per_page', 'total']]);
        $response->assertJsonCount(2, 'data');
        $response->assertJsonPath('data.0.attributes.title', 'Art show');
        $response->assertJsonPath('data.1.attributes.title', 'Basketball game');
        $response->assertJsonPath('meta.total', 2);
    }

    #[Test]
    public function it_narrows_the_list_to_a_slice_and_a_type(): void
    {
        [$user, $vault, $jim] = $this->office();
        $prank = $this->lifeEventOn($vault, '2025-03-01', [$jim], 'Jello stapler');
        $this->lifeEventOn($vault, '2025-05-01', [$jim], 'Dundies');
        $this->lifeEventOn($vault, '2023-04-01', [$jim], 'Fun run')->update(['life_event_type_id' => $prank->life_event_type_id]);

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events", ['slice' => '2025', 'life_event_type' => $prank->lifeEventType->uuid])
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.attributes.title', 'Jello stapler');
    }

    #[Test]
    public function it_narrows_the_list_to_the_past(): void
    {
        $this->travelTo('2026-11-22 10:00:00');

        [$user, $vault, $jim] = $this->office();
        $user->update(['timezone' => 'UTC']);
        $this->lifeEventOn($vault, '2026-12-18', [$jim], 'Christmas party');
        $this->lifeEventOn($vault, '2023-04-01', [$jim], 'Fun run');
        $this->lifeEventOn($vault, '2025-05-01', [$jim], 'Dundies');

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events", ['slice' => 'past'])
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.attributes.title', 'Dundies');
    }

    #[Test]
    public function it_narrows_the_list_to_a_type_deleted_since(): void
    {
        [$user, $vault, $jim] = $this->office();
        $prank = $this->lifeEventOn($vault, '2025-03-01', [$jim], 'Jello stapler');
        $this->lifeEventOn($vault, '2025-05-01', [$jim], 'Dundies');
        $prank->lifeEventType->delete();

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events", ['life_event_type' => $prank->lifeEventType->uuid])
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.attributes.title', 'Jello stapler');
    }

    #[Test]
    public function it_refuses_a_slice_it_does_not_know_and_a_type_of_another_account(): void
    {
        [$user, $vault] = $this->office();

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events", ['slice' => 'next'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('slice');

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events", ['life_event_type' => LifeEventType::factory()->create()->uuid])
            ->assertNotFound();
    }

    #[Test]
    public function it_lists_the_life_events_one_contact_took_part_in(): void
    {
        [$user, $vault, $jim, $pam] = $this->office();
        $this->lifeEventOn($vault, '2026-03-01', [$jim, $pam], 'Booze cruise');
        $this->lifeEventOn($vault, '2026-05-01', [$pam], 'Art show');

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events", ['contact' => $jim->uuid]);

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.attributes.title', 'Booze cruise');
    }

    #[Test]
    public function it_does_not_find_a_vault_of_another_account(): void
    {
        [$user] = $this->office();
        [, $stamford, $karen] = $this->office();
        $this->lifeEventOn($stamford, '2026-03-01', [$karen], 'Branch merger');

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$stamford->uuid}/life-events")->assertNotFound();
    }

    #[Test]
    public function it_shows_a_life_event_with_who_was_there_and_its_fields(): void
    {
        [$user, $vault, $jim, $pam] = $this->office();
        $lifeEvent = $this->lifeEventOn($vault, '2026-03-01', [$jim, $pam], 'Booze cruise');
        $this->valueOn($lifeEvent, 'Boat', 'Lake Wallenpaupack', sensitive: false);

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}");

        $response->assertOk();
        $response->assertJsonStructure(['data' => $this->jsonStructure]);
        $response->assertJsonPath('data.attributes.happened_on', '2026-03-01');
        $response->assertJsonPath('data.attributes.participants.0.name', $jim->name);
        $response->assertJsonPath('data.attributes.participants.1.name', $pam->name);
        $response->assertJsonPath('data.attributes.fields.0.label', 'Boat');
        $response->assertJsonPath('data.attributes.fields.0.value', 'Lake Wallenpaupack');
        $response->assertJsonPath('data.links.web', route('contacts.show', [$vault, $jim]));
    }

    #[Test]
    public function it_shows_when_a_life_event_happened_and_the_part_each_participant_took(): void
    {
        [$user, $vault, $jim] = $this->office();
        $lifeEvent = $this->lifeEventOn($vault, '2026-03-01', [$jim], 'Beet harvest');
        $lifeEvent->update(['ended_on' => '2026-03-03', 'happened_at_time' => '06:30:00', 'timezone' => 'America/New_York']);
        $lifeEvent->participants()->first()->update(['role' => 'Picker', 'notes' => 'Wore a bear costume']);
        $farm = Entity::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'entity_type_id' => EntityType::factory()->create(['account_id' => $user->account_id])->id, 'name' => 'Schrute Farms']);
        LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_type' => $farm->getMorphClass(), 'participant_id' => $farm->id, 'position' => 1, 'role' => 'Host']);

        Sanctum::actingAs($user);

        $response = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}");

        $response->assertOk();
        $response->assertJsonPath('data.attributes.date_precision', 'day');
        $response->assertJsonPath('data.attributes.ended_on', '2026-03-03');
        $response->assertJsonPath('data.attributes.happened_at_time', '06:30');
        $response->assertJsonPath('data.attributes.timezone', 'America/New_York');
        $response->assertJsonPath('data.attributes.participants.0.role', 'Picker');
        $response->assertJsonPath('data.attributes.participants.0.notes', 'Wore a bear costume');
        $response->assertJsonCount(1, 'data.attributes.participants');
        $response->assertJsonPath('data.attributes.entity_participants.0.id', $farm->uuid);
        $response->assertJsonPath('data.attributes.entity_participants.0.name', 'Schrute Farms');
        $response->assertJsonPath('data.attributes.entity_participants.0.role', 'Host');
    }

    #[Test]
    public function it_hides_a_sensitive_value_from_a_key_without_the_scope(): void
    {
        [$user, $vault, $jim] = $this->office();
        $lifeEvent = $this->lifeEventOn($vault, '2026-03-01', [$jim], 'Doctor visit');
        $this->valueOn($lifeEvent, 'Diagnosis', 'Vasectomy', sensitive: true);

        $this->withToken($user->createToken('Dwight’s script')->plainTextToken)
            ->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}")
            ->assertOk()
            ->assertJsonPath('data.attributes.fields.0.value', null)
            ->assertJsonPath('data.attributes.fields.0.is_hidden', true);
    }

    #[Test]
    public function it_hides_a_value_held_in_a_sensitive_repeater_from_a_key_without_the_scope(): void
    {
        [$user, $vault, $jim] = $this->office();
        $lifeEvent = $this->lifeEventOn($vault, '2026-03-01', [$jim], 'Doctor visit');
        $this->valueOn($lifeEvent, 'Diagnosis', 'Vasectomy', sensitive: false);
        $repeater = Field::factory()->repeater()->sensitive()->create(['account_id' => $user->account_id]);
        Field::query()->where('label', 'Diagnosis')->update(['parent_field_id' => $repeater->id]);

        $this->withToken($user->createToken('Dwight’s script')->plainTextToken)
            ->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}")
            ->assertOk()
            ->assertJsonPath('data.attributes.fields.0.value', null)
            ->assertJsonPath('data.attributes.fields.0.is_hidden', true);
    }

    #[Test]
    public function it_shows_a_sensitive_value_to_a_key_holding_the_scope(): void
    {
        [$user, $vault, $jim] = $this->office();
        $lifeEvent = $this->lifeEventOn($vault, '2026-03-01', [$jim], 'Doctor visit');
        $this->valueOn($lifeEvent, 'Diagnosis', 'Vasectomy', sensitive: true);

        $this->withToken($user->createToken('Dwight’s trusted script', ['sensitive-fields'])->plainTextToken)
            ->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}")
            ->assertOk()
            ->assertJsonPath('data.attributes.fields.0.value', 'Vasectomy')
            ->assertJsonPath('data.attributes.fields.0.is_hidden', false);
    }

    #[Test]
    public function it_does_not_find_a_life_event_through_another_vault_of_the_account(): void
    {
        [$user, $vault, $jim] = $this->office();
        $nashua = Vault::factory()->create(['account_id' => $user->account_id]);
        $lifeEvent = $this->lifeEventOn($vault, '2026-03-01', [$jim], 'Booze cruise');

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$nashua->uuid}/life-events/{$lifeEvent->uuid}")->assertNotFound();
    }

    #[Test]
    public function it_writes_down_a_life_event(): void
    {
        Queue::fake();
        [$user, $vault, $jim, $pam] = $this->office();
        $meal = $this->lifeEventTypeAsking($user, 'Meal', ['Dish' => FieldTypeEnum::Text]);
        $dish = $meal->structure->publishedVersion->inputFields()->firstOrFail();

        Sanctum::actingAs($user);

        $response = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", [
            'life_event_type' => $meal->uuid,
            'happened_on' => '2026-10-09',
            'participants' => [$pam->uuid, $jim->uuid],
            'title' => 'Lunch at Cugino’s',
            'fields' => [$dish->id => 'Chicken parm'],
        ]);

        $response->assertCreated();
        $response->assertJsonStructure(['data' => $this->jsonStructure]);
        $response->assertJsonPath('data.attributes.created_from', 'api');
        $response->assertJsonPath('data.attributes.user_was_there', false);
        $response->assertJsonPath('data.attributes.participants.0.name', $pam->name);
        $response->assertJsonPath('data.attributes.fields.0.value', 'Chicken parm');
        $this->assertDatabaseHas('life_events', ['vault_id' => $vault->id, 'title' => 'Lunch at Cugino’s', 'created_from' => 'api', 'participant_count' => 2]);
    }

    #[Test]
    public function it_writes_down_a_date_in_another_calendar_whose_year_is_unknown(): void
    {
        Queue::fake();
        [$user, $vault, $jim, $pam] = $this->office();
        $wedding = $this->lifeEventTypeAsking($user, 'Wedding', ['Anniversary' => FieldTypeEnum::RecurringDate]);
        $anniversary = $wedding->structure->publishedVersion->inputFields()->firstOrFail();

        Sanctum::actingAs($user);

        $response = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", [
            'life_event_type' => $wedding->uuid,
            'happened_on' => '2026-10-09',
            'participants' => [$pam->uuid, $jim->uuid],
            'calendars' => [$anniversary->id => 'islamic-civil'],
            'fields' => [$anniversary->id => ['year' => null, 'month' => 9, 'day' => 1, 'is_leap_month' => false]],
            'year_is_unknown' => [$anniversary->id => true],
        ]);

        $response->assertCreated();
        $response->assertJsonPath('data.attributes.fields.0.input.calendar', 'islamic-civil');
        $response->assertJsonPath('data.attributes.fields.0.input.year_is_unknown', true);
        $this->assertDatabaseHas('field_values', ['field_id' => $anniversary->id, 'calendar_system' => 'islamic-civil', 'calendar_year' => null, 'calendar_month' => 9, 'value_date' => null]);
    }

    #[Test]
    public function it_finds_each_participant_by_either_address_in_the_order_sent(): void
    {
        Queue::fake();
        [$user, $vault, $jim, $pam] = $this->office();
        $meal = $this->lifeEventTypeAsking($user, 'Meal', []);

        Sanctum::actingAs($user);

        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", [
            'life_event_type' => $meal->uuid,
            'happened_on' => '2026-10-09',
            'participants' => [$pam->slug, $jim->uuid],
        ])
            ->assertCreated()
            ->assertJsonPath('data.attributes.participants.0.name', $pam->name)
            ->assertJsonPath('data.attributes.participants.1.name', $jim->name);
    }

    #[Test]
    public function it_does_not_find_a_participant_of_another_vault(): void
    {
        [$user, $vault, $jim] = $this->office();
        $meal = $this->lifeEventTypeAsking($user, 'Meal', []);
        $toby = Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => Vault::factory()->create(['account_id' => $user->account_id])->id,
            'first_name' => 'Toby',
        ]);

        Sanctum::actingAs($user);

        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", [
            'life_event_type' => $meal->uuid,
            'happened_on' => '2026-10-09',
            'participants' => [$jim->uuid, $toby->uuid],
        ])->assertNotFound();

        $this->assertDatabaseMissing('life_events', ['vault_id' => $vault->id]);
    }

    #[Test]
    public function it_validates_what_a_life_event_needs(): void
    {
        [$user, $vault] = $this->office();

        Sanctum::actingAs($user);

        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", ['participants' => [], 'user_was_there' => 'perhaps'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['life_event_type', 'happened_on', 'participants', 'user_was_there']);
    }

    #[Test]
    public function it_refuses_a_value_for_a_file_field_that_is_not_a_file(): void
    {
        [$user, $vault, $jim] = $this->office();
        $party = $this->lifeEventTypeAsking($user, 'Party', ['Invitation' => FieldTypeEnum::File]);
        $invitation = $party->structure->publishedVersion->inputFields()->firstOrFail();

        Sanctum::actingAs($user);

        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", [
            'life_event_type' => $party->uuid,
            'happened_on' => '2026-10-09',
            'participants' => [$jim->uuid],
            'fields' => [$invitation->id => 'invitation.pdf'],
        ])->assertUnprocessable()->assertJsonValidationErrors(["fields.{$invitation->id}"]);
    }

    #[Test]
    public function it_records_a_life_event_with_a_file_sent_as_multipart(): void
    {
        Queue::fake();
        Storage::fake('local');

        [$user, $vault, $jim] = $this->office();
        $party = $this->lifeEventTypeAsking($user, 'Party', ['Invitation' => FieldTypeEnum::File]);
        $invitation = $party->structure->publishedVersion->inputFields()->firstOrFail();

        Sanctum::actingAs($user);

        $response = $this->post("/api/v1/vaults/{$vault->uuid}/life-events", [
            'life_event_type' => $party->uuid,
            'happened_on' => '2026-10-09',
            'participants' => [$jim->uuid],
            'fields' => [$invitation->id => UploadedFile::fake()->create('invitation.pdf', 4, 'application/pdf')],
        ], ['Accept' => 'application/json']);

        $lifeEvent = LifeEvent::query()->sole();
        $file = FieldValue::query()->where('field_id', $invitation->id)->sole()->file;

        $response->assertCreated();
        $response->assertJsonPath('data.attributes.fields.0.file.name', 'invitation.pdf');
        $response->assertJsonPath('data.attributes.fields.0.file.content', route('api.v1.lifeEvents.files.content.show', [$vault, $lifeEvent, $file->uuid]));
    }

    #[Test]
    public function it_keeps_a_required_file_left_out_of_an_update_sent_as_a_post_that_declares_a_put(): void
    {
        Queue::fake();
        Storage::fake('local');

        [$user, $vault, $jim] = $this->office();
        $party = $this->lifeEventTypeAsking($user, 'Party', ['Invitation' => FieldTypeEnum::File, 'Theme' => FieldTypeEnum::Text]);
        [$invitation, $theme] = $party->structure->publishedVersion->inputFields()->sortBy('position')->values()->all();
        Field::query()->whereKey($invitation->id)->update(['is_required' => true]);
        $lifeEvent = $this->recorded($user, $vault, $jim, $party, [$invitation->id => UploadedFile::fake()->create('invitation.pdf', 4, 'application/pdf')]);

        Sanctum::actingAs($user);

        $this->post("/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}", [
            '_method' => 'PUT',
            'title' => 'Dinner party',
            'fields' => [$theme->id => 'Snip snap'],
        ], ['Accept' => 'application/json'])->assertOk();

        $this->assertDatabaseHas('life_events', ['id' => $lifeEvent->id, 'title' => 'Dinner party']);
        $this->assertDatabaseHas('field_values', ['field_id' => $invitation->id, 'valuable_id' => $lifeEvent->id]);
    }

    #[Test]
    public function it_removes_a_file_sent_empty_in_an_update(): void
    {
        Queue::fake();
        Storage::fake('local');

        [$user, $vault, $jim] = $this->office();
        $party = $this->lifeEventTypeAsking($user, 'Party', ['Invitation' => FieldTypeEnum::File]);
        $invitation = $party->structure->publishedVersion->inputFields()->firstOrFail();
        $lifeEvent = $this->recorded($user, $vault, $jim, $party, [$invitation->id => UploadedFile::fake()->create('invitation.pdf', 4, 'application/pdf')]);

        Sanctum::actingAs($user);

        $this->post("/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}", [
            '_method' => 'PUT',
            'fields' => [$invitation->id => ''],
        ], ['Accept' => 'application/json'])->assertOk();

        $this->assertDatabaseMissing('field_values', ['field_id' => $invitation->id, 'valuable_id' => $lifeEvent->id]);
    }

    #[Test]
    public function it_refuses_a_type_that_can_no_longer_be_chosen(): void
    {
        Queue::fake();
        [$user, $vault, $jim] = $this->office();
        $funRun = $this->lifeEventTypeAsking($user, 'Fun run');
        $funRun->update(['is_active' => false]);

        Sanctum::actingAs($user);

        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", [
            'life_event_type' => $funRun->uuid,
            'happened_on' => '2026-10-09',
            'participants' => [$jim->uuid],
        ])->assertUnprocessable()->assertJsonValidationErrors(['life_event_type']);
    }

    #[Test]
    public function it_refuses_to_say_the_user_missed_a_life_event_of_their_own(): void
    {
        Queue::fake();
        [$user, $vault, $jim] = $this->office();
        $jim->update(['is_me' => true]);

        Sanctum::actingAs($user);

        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", [
            'life_event_type' => $this->lifeEventTypeAsking($user, 'Reflection')->uuid,
            'happened_on' => '2026-10-09',
            'participants' => [$jim->uuid],
            'user_was_there' => false,
        ])->assertUnprocessable()->assertJsonValidationErrors(['user_was_there']);
    }

    #[Test]
    public function it_corrects_a_life_event_and_keeps_its_values_when_none_are_sent(): void
    {
        Queue::fake();
        [$user, $vault, $jim, $pam] = $this->office();
        $meal = $this->lifeEventTypeAsking($user, 'Meal', ['Dish' => FieldTypeEnum::Text]);
        $dish = $meal->structure->publishedVersion->inputFields()->firstOrFail();
        $lifeEvent = $this->recorded($user, $vault, $jim, $meal, [$dish->id => 'Chicken parm']);

        Sanctum::actingAs($user);

        $response = $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}", [
            'life_event_type' => $meal->uuid,
            'happened_on' => '2026-10-10',
            'participants' => [$jim->uuid, $pam->uuid],
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.attributes.happened_on', '2026-10-10');
        $response->assertJsonPath('data.attributes.participants.1.name', $pam->name);
        $this->assertDatabaseHas('field_values', ['valuable_id' => $lifeEvent->id, 'field_id' => $dish->id, 'value_string' => 'Chicken parm']);
    }

    #[Test]
    public function it_keeps_what_is_left_out_of_an_update(): void
    {
        Queue::fake();
        [$user, $vault, $jim, $pam] = $this->office();
        $meal = $this->lifeEventTypeAsking($user, 'Meal');

        Sanctum::actingAs($user);

        $uuid = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", [
            'life_event_type' => $meal->uuid,
            'happened_on' => '2026-10-09',
            'participants' => [$jim->uuid, $pam->uuid],
            'title' => 'Lunch at Cugino’s',
            'location' => 'Scranton',
            'duration_in_minutes' => 90,
            'user_was_there' => false,
        ])->json('data.id');

        $response = $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/life-events/{$uuid}", [
            'narrative' => 'Jim proposed a toast.',
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.attributes.life_event_type.id', $meal->uuid);
        $response->assertJsonPath('data.attributes.happened_on', '2026-10-09');
        $response->assertJsonPath('data.attributes.participants.1.name', $pam->name);
        $response->assertJsonPath('data.attributes.user_was_there', false);
        $this->assertDatabaseHas('life_events', [
            'uuid' => $uuid,
            'title' => 'Lunch at Cugino’s',
            'narrative' => 'Jim proposed a toast.',
            'location' => 'Scranton',
            'duration_in_minutes' => 90,
            'participant_count' => 2,
            'user_was_there' => false,
        ]);
    }

    #[Test]
    public function it_writes_keeps_replaces_and_removes_the_end_date(): void
    {
        Queue::fake();
        [$user, $vault, $jim] = $this->office();
        $url = "/api/v1/vaults/{$vault->uuid}/life-events";
        $trip = ['life_event_type' => $this->lifeEventTypeAsking($user, 'Trip')->uuid, 'happened_on' => '2026-10-09', 'participants' => [$jim->uuid]];

        Sanctum::actingAs($user);

        $this->json('POST', $url, [...$trip, 'ended_on' => '2026-10-08'])->assertUnprocessable()->assertJsonValidationErrors('ended_on');
        $this->json('POST', $url, [...$trip, 'ended_on' => '11/10/2026'])->assertUnprocessable()->assertJsonValidationErrors('ended_on');
        $this->json('POST', $url, [...$trip, 'ended_on' => '2026-10-09'])->assertCreated()->assertJsonPath('data.attributes.ended_on', null);

        $id = $this->json('POST', $url, [...$trip, 'ended_on' => '2026-10-11'])
            ->assertCreated()
            ->assertJsonPath('data.attributes.ended_on', '2026-10-11')
            ->json('data.id');

        $this->json('PUT', "{$url}/{$id}", ['title' => 'Niagara Falls'])->assertOk()->assertJsonPath('data.attributes.ended_on', '2026-10-11');
        $this->json('PUT', "{$url}/{$id}", ['happened_on' => '2026-10-12'])->assertUnprocessable()->assertJsonValidationErrors('ended_on');
        $this->json('GET', "{$url}/{$id}")->assertJsonPath('data.attributes.happened_on', '2026-10-09');
        $this->json('PUT', "{$url}/{$id}", ['ended_on' => '2026-10-14'])->assertOk()->assertJsonPath('data.attributes.ended_on', '2026-10-14');
        $this->json('PUT', "{$url}/{$id}", ['ended_on' => null])->assertOk()->assertJsonPath('data.attributes.ended_on', null);
    }

    #[Test]
    public function it_clears_a_field_sent_as_null(): void
    {
        Queue::fake();
        [$user, $vault, $jim] = $this->office();
        $meal = $this->lifeEventTypeAsking($user, 'Meal');
        $lifeEvent = $this->recorded($user, $vault, $jim, $meal);
        $lifeEvent->update(['title' => 'Lunch at Cugino’s', 'location' => 'Scranton']);

        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}", [
            'title' => null,
        ])->assertOk();

        $this->assertDatabaseHas('life_events', ['id' => $lifeEvent->id, 'title' => null, 'location' => 'Scranton']);
    }

    #[Test]
    public function it_refuses_a_date_sent_as_null(): void
    {
        [$user, $vault, $jim] = $this->office();
        $meal = $this->lifeEventTypeAsking($user, 'Meal');
        $lifeEvent = $this->recorded($user, $vault, $jim, $meal);

        Sanctum::actingAs($user);

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}", [
            'happened_on' => null,
        ])->assertUnprocessable()->assertJsonValidationErrors(['happened_on']);
    }

    #[Test]
    public function it_keeps_a_sensitive_value_the_key_cannot_see_when_the_fields_are_replaced(): void
    {
        Queue::fake();
        [$user, $vault, $jim] = $this->office();
        $visit = $this->lifeEventTypeHolding($user, 'Doctor visit', function (SectionVersion $sectionVersion): void {
            Field::factory()->create(['section_version_id' => $sectionVersion->id, 'label' => 'Doctor', 'position' => 1]);
            Field::factory()->create(['section_version_id' => $sectionVersion->id, 'label' => 'Diagnosis', 'position' => 2, 'is_sensitive' => true]);
        });
        [$doctor, $diagnosis] = $visit->structure->publishedVersion->inputFields()->all();
        $lifeEvent = $this->recorded($user, $vault, $jim, $visit, [$doctor->id => 'Dr. Ken', $diagnosis->id => 'Vasectomy']);

        $this->withToken($user->createToken('Dwight’s script')->plainTextToken)
            ->json('PUT', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}", [
                'life_event_type' => $visit->uuid,
                'happened_on' => '2026-10-09',
                'participants' => [$jim->uuid],
                'fields' => [$doctor->id => 'Dr. Jacobs'],
            ]);

        $this->assertDatabaseHas('field_values', ['valuable_id' => $lifeEvent->id, 'field_id' => $diagnosis->id, 'value_string' => 'Vasectomy']);
    }

    #[Test]
    public function it_keeps_a_repetition_sent_back_under_the_row_the_life_event_gives(): void
    {
        Queue::fake();
        [$user, $vault, $jim] = $this->office();
        FieldValueRow::factory()->create();
        $party = $this->lifeEventTypeHolding($user, 'Party', function (SectionVersion $sectionVersion): void {
            $guests = Field::factory()->repeater()->create(['section_version_id' => $sectionVersion->id, 'label' => 'Guests']);
            Field::factory()->create(['section_version_id' => $sectionVersion->id, 'parent_field_id' => $guests->id, 'label' => 'Guest']);
        });
        $guests = $party->structure->publishedVersion->inputFields()->firstOrFail();
        $guest = $guests->children->firstOrFail();
        $lifeEvent = $this->recorded($user, $vault, $jim, $party, [$guests->id => [['values' => [$guest->id => 'Dwight']]]]);
        $repetition = FieldValueRow::query()->where('valuable_id', $lifeEvent->id)->firstOrFail();

        Sanctum::actingAs($user);

        $row = $this->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}")
            ->json('data.attributes.fields.0.row');

        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}", [
            'life_event_type' => $party->uuid,
            'happened_on' => '2026-10-09',
            'participants' => [$jim->uuid],
            'fields' => [$guests->id => [['id' => $row, 'values' => [$guest->id => 'Dwight Schrute']]]],
        ])->assertOk();

        $this->assertModelExists($repetition);
        $this->assertDatabaseHas('field_values', ['field_value_row_id' => $repetition->id, 'field_id' => $guest->id, 'value_string' => 'Dwight Schrute']);
    }

    #[Test]
    public function it_deletes_a_life_event(): void
    {
        Queue::fake();
        [$user, $vault, $jim] = $this->office();
        $lifeEvent = $this->recorded($user, $vault, $jim, $this->lifeEventTypeAsking($user, 'Meal'));

        Sanctum::actingAs($user);

        $this->json('DELETE', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}")->assertNoContent();

        $this->assertSoftDeleted($lifeEvent);
    }

    #[Test]
    public function it_reports_no_group_once_the_group_is_deleted(): void
    {
        [$user, $vault, $jim] = $this->office();
        $group = Group::factory()->create(['vault_id' => $vault->id]);
        $lifeEvent = $this->lifeEventOn($vault, '2026-03-01', [$jim], 'Basketball game');
        $lifeEvent->update(['group_id' => $group->id]);
        $group->delete();

        Sanctum::actingAs($user);

        $this->json('GET', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}")
            ->assertOk()
            ->assertJsonPath('data.attributes.group', null);
    }

    #[Test]
    public function it_follows_the_write_matrix_for_the_in_person_answer(): void
    {
        Queue::fake();
        [$user, $vault, $jim] = $this->office();
        Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $meal = $this->lifeEventTypeAsking($user, 'Meal');
        $meal->update(['is_in_person' => true]);
        $body = ['life_event_type' => $meal->uuid, 'happened_on' => '2026-10-09', 'participants' => [$jim->uuid], 'user_was_there' => true];

        Sanctum::actingAs($user);

        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", $body)
            ->assertCreated()->assertJsonPath('data.attributes.is_in_person', true);
        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", [...$body, 'is_in_person' => null])
            ->assertCreated()->assertJsonPath('data.attributes.is_in_person', null);
        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", [...$body, 'is_in_person' => false])
            ->assertCreated()->assertJsonPath('data.attributes.is_in_person', false);
        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", [...$body, 'is_in_person' => 'maybe'])
            ->assertUnprocessable()->assertJsonValidationErrors(['is_in_person']);
        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", [...$body, 'user_was_there' => false, 'participants' => [$jim->uuid], 'is_in_person' => true])
            ->assertUnprocessable()->assertJsonValidationErrors(['is_in_person']);
    }

    #[Test]
    public function it_takes_the_booleans_laravel_accepts_for_the_in_person_answer(): void
    {
        Queue::fake();
        [$user, $vault, $jim] = $this->office();
        Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $meal = $this->lifeEventTypeAsking($user, 'Meal');
        $body = ['life_event_type' => $meal->uuid, 'happened_on' => '2026-10-09', 'participants' => [$jim->uuid], 'user_was_there' => true];

        Sanctum::actingAs($user);

        foreach ([[1, true], ['1', true], [0, false], ['0', false]] as [$sent, $stored]) {
            $created = $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", [...$body, 'is_in_person' => $sent])
                ->assertCreated()->assertJsonPath('data.attributes.is_in_person', $stored);

            $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/life-events/{$created->json('data.id')}", ['is_in_person' => ! $stored ? 1 : '0'])
                ->assertOk()->assertJsonPath('data.attributes.is_in_person', ! $stored);
        }
    }

    #[Test]
    public function it_keeps_clears_or_replaces_the_answer_on_update(): void
    {
        Queue::fake();
        [$user, $vault, $jim] = $this->office();
        Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $meal = $this->lifeEventTypeAsking($user, 'Meal');
        $lifeEvent = $this->recorded($user, $vault, $jim, $meal);
        $lifeEvent->update(['is_in_person' => true, 'user_was_there' => true]);
        $url = "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}";

        Sanctum::actingAs($user);

        $this->json('PUT', $url, ['title' => 'Dinner'])->assertOk()->assertJsonPath('data.attributes.is_in_person', true);
        $this->json('PUT', $url, ['is_in_person' => false])->assertOk()->assertJsonPath('data.attributes.is_in_person', false);
        $this->json('PUT', $url, ['is_in_person' => null])->assertOk()->assertJsonPath('data.attributes.is_in_person', null);
    }

    #[Test]
    public function it_filters_the_list_by_mode_before_counting_and_leaves_it_alone_without_a_filter(): void
    {
        [$user, $vault, $jim] = $this->office();
        $this->lifeEventOn($vault, '2026-03-01', [$jim], 'Yes')->update(['is_in_person' => true]);
        $this->lifeEventOn($vault, '2026-03-02', [$jim], 'No')->update(['is_in_person' => false]);
        $this->lifeEventOn($vault, '2026-03-03', [$jim], 'Unsaid');
        $other = Vault::factory()->create(['account_id' => $user->account_id]);
        $this->lifeEventOn($other, '2026-03-04', [], 'Elsewhere')->update(['is_in_person' => true]);

        Sanctum::actingAs($user);

        $list = "/api/v1/vaults/{$vault->uuid}/life-events";

        $this->json('GET', $list)->assertOk()->assertJsonPath('meta.total', 3);
        $this->json('GET', $list, ['in_person' => 'true', 'per_page' => 1])->assertOk()
            ->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.attributes.title', 'Yes');
        $this->json('GET', $list, ['in_person' => 'false'])->assertOk()->assertJsonPath('data.0.attributes.title', 'No');
        $this->json('GET', $list, ['in_person' => 'unspecified'])->assertOk()
            ->assertJsonCount(1, 'data')->assertJsonPath('data.0.attributes.title', 'Unsaid');
        $this->json('GET', $list, ['in_person' => 'sometimes'])->assertUnprocessable()->assertJsonValidationErrors(['in_person']);
    }

    #[Test]
    public function it_refuses_to_write_a_sensitive_field_without_the_scope(): void
    {
        Queue::fake();
        [$user, $vault, $jim] = $this->office();
        $visit = $this->lifeEventTypeHolding($user, 'Doctor visit', function (SectionVersion $sectionVersion): void {
            Field::factory()->sensitive()->create(['section_version_id' => $sectionVersion->id, 'label' => 'Diagnosis', 'position' => 1]);
        });
        $diagnosis = $visit->structure->publishedVersion->inputFields()->sole();
        $lifeEvent = $this->recorded($user, $vault, $jim, $visit, [$diagnosis->id => 'Vasectomy']);
        $payload = ['life_event_type' => $visit->uuid, 'happened_on' => '2026-10-09', 'participants' => [$jim->uuid], 'fields' => [$diagnosis->id => 'Flu']];

        $this->withToken($user->createToken('Dwight’s script')->plainTextToken);
        $this->json('PUT', "/api/v1/vaults/{$vault->uuid}/life-events/{$lifeEvent->uuid}", $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors("fields.{$diagnosis->id}");
        $this->json('POST', "/api/v1/vaults/{$vault->uuid}/life-events", $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors("fields.{$diagnosis->id}");

        $this->assertDatabaseHas('field_values', ['valuable_id' => $lifeEvent->id, 'value_string' => 'Vasectomy']);
    }

    /** @return array{0: User, 1: Vault, 2: Contact, 3: Contact} */
    private function office(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $person = fn (string $name): Contact => Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => $name]);

        return [$user, $vault, $person('Jim'), $person('Pam')];
    }

    /** @param  list<Contact>  $people */
    private function lifeEventOn(Vault $vault, string $on, array $people, string $title): LifeEvent
    {
        $lifeEvent = LifeEvent::factory()->create(['vault_id' => $vault->id, 'happened_on' => $on, 'title' => $title, 'participant_count' => count($people)]);

        foreach ($people as $position => $person) {
            LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_id' => $person->id, 'position' => $position]);
        }

        return $lifeEvent;
    }

    private function valueOn(LifeEvent $lifeEvent, string $label, string $text, bool $sensitive): void
    {
        $field = Field::factory()->create(['account_id' => $lifeEvent->account_id, 'type' => FieldTypeEnum::Text, 'label' => $label, 'is_sensitive' => $sensitive]);

        FieldValue::factory()->create([
            'valuable_type' => LifeEvent::class,
            'valuable_id' => $lifeEvent->id,
            'account_id' => $lifeEvent->account_id,
            'vault_id' => $lifeEvent->vault_id,
            'field_id' => $field->id,
            'value_string' => $text,
        ]);
    }

    /** @param  array<int, mixed>  $values */
    private function recorded(User $user, Vault $vault, Contact $contact, LifeEventType $type, array $values = []): LifeEvent
    {
        return new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $contact,
            lifeEventType: $type,
            happenedOn: CarbonImmutable::parse('2026-10-09'),
            values: $values,
        )->execute();
    }
}
