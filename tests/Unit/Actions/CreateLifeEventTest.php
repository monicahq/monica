<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateLifeEvent;
use App\Enums\FieldTypeEnum;
use App\Enums\LifeEventSourceEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\LifeEventCannotBeInPerson;
use App\Exceptions\LifeEventPeriodIsInvalid;
use App\Exceptions\LifeEventTypeIsNotAvailable;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Group;
use App\Models\LifeEvent;
use App\Models\StructureVersionSection;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CreateLifeEventTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_records_a_life_event_with_everybody_who_was_there(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = $this->contactOn($vault, 'Jim');
        $pam = $this->contactOn($vault, 'Pam');
        $lifeEventType = $this->lifeEventTypeAsking($user, 'Move');

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $lifeEventType,
            happenedOn: CarbonImmutable::parse('2026-07-03'),
            title: 'Moved to a house near the office',
            narrative: 'The one Jim bought for his parents.',
            location: 'Scranton',
            durationInMinutes: 240,
            participants: [$pam],
        )->execute();

        $this->assertInstanceOf(LifeEvent::class, $lifeEvent);
        $this->assertDatabaseHas('life_events', [
            'id' => $lifeEvent->id,
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'life_event_type_id' => $lifeEventType->id,
            'structure_version_id' => $lifeEventType->structure->published_version_id,
            'title' => 'Moved to a house near the office',
            'narrative' => 'The one Jim bought for his parents.',
            'location' => 'Scranton',
            'duration_in_minutes' => 240,
            'date_precision' => 'day',
            'created_from' => 'contact',
            'created_by_user_id' => $user->id,
            'participant_count' => 2,
        ]);
        $this->assertDatabaseHas('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $jim->id, 'position' => 0]);
        $this->assertDatabaseHas('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $pam->id, 'position' => 1]);
        $this->assertEquals(1, $lifeEventType->structure->publishedVersion->refresh()->record_count);

        Queue::assertPushedOn('low', LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::LifeEventCreation);

        $this->assertDatabaseHas('getting_started_completions', ['user_id' => $user->id, 'step' => 'first_life_event']);
    }

    #[Test]
    public function it_records_where_the_life_event_was_written(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $michael = $this->contactOn($vault, 'Michael');

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $michael,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Promotion'),
            happenedOn: CarbonImmutable::parse('2026-10-11'),
            createdFrom: LifeEventSourceEnum::Dashboard,
        )->execute();

        $this->assertDatabaseHas('life_events', [
            'id' => $lifeEvent->id,
            'created_from' => 'dashboard',
        ]);
    }

    #[Test]
    public function it_saves_the_custom_fields_of_its_type(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $dwight = $this->contactOn($vault, 'Dwight');
        $lifeEventType = $this->lifeEventTypeAsking($user, 'Harvest', ['Crop' => FieldTypeEnum::Text]);
        $crop = StructureVersionSection::query()
            ->where('structure_version_id', $lifeEventType->structure->published_version_id)
            ->firstOrFail()
            ->sectionVersion->fields->firstOrFail();

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $dwight,
            lifeEventType: $lifeEventType,
            happenedOn: CarbonImmutable::parse('2026-09-01'),
            values: [$crop->id => 'Beets'],
        )->execute();

        $this->assertDatabaseHas('field_values', [
            'valuable_type' => LifeEvent::class,
            'valuable_id' => $lifeEvent->id,
            'field_id' => $crop->id,
            'value_string' => 'Beets',
        ]);
    }

    #[Test]
    public function it_records_where_it_was_written_from(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $this->contactOn($vault, 'Kevin'),
            lifeEventType: $this->lifeEventTypeAsking($user, 'Chili day'),
            happenedOn: CarbonImmutable::parse('2026-09-01'),
            createdFrom: LifeEventSourceEnum::Api,
        )->execute();

        $this->assertDatabaseHas('life_events', ['id' => $lifeEvent->id, 'created_from' => 'api']);
    }

    #[Test]
    public function it_counts_the_life_event_for_every_participant(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = $this->contactOn($vault, 'Jim');
        $pam = $this->contactOn($vault, 'Pam');

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Wedding'),
            happenedOn: CarbonImmutable::parse('2026-10-10'),
            participants: [$pam],
            userWasThere: true,
        )->execute();

        foreach ([$jim, $pam] as $person) {
            $person->refresh();

            $this->assertEquals(1, $person->life_event_count);
            $this->assertEquals('2026-10-10', $person->last_life_event_at?->toDateString());
            $this->assertEquals('2026-10-10', $person->last_interaction_at?->toDateString());
        }
    }

    #[Test]
    public function it_leaves_a_later_last_life_event_alone(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = $this->contactOn($vault, 'Jim');
        $jim->forceFill(['last_life_event_at' => '2026-09-01 00:00:00'])->saveQuietly();

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Prank'),
            happenedOn: CarbonImmutable::parse('2026-02-14'),
        )->execute();

        $this->assertEquals('2026-09-01', $jim->refresh()->last_life_event_at?->toDateString());
        $this->assertEquals(1, $jim->life_event_count);
    }

    #[Test]
    public function it_lists_a_participant_once(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = $this->contactOn($vault, 'Jim');

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Call'),
            happenedOn: CarbonImmutable::parse('2026-03-01'),
            participants: [$jim],
        )->execute();

        $this->assertEquals(1, $lifeEvent->participant_count);
        $this->assertEquals(1, $jim->refresh()->life_event_count);
    }

    #[Test]
    public function it_refuses_a_participant_of_another_vault(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $stamford = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->expectException(ModelNotFoundException::class);

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $this->contactOn($vault, 'Jim'),
            lifeEventType: $this->lifeEventTypeAsking($user, 'Meeting'),
            happenedOn: CarbonImmutable::parse('2026-03-01'),
            participants: [$this->contactOn($stamford, 'Karen')],
        )->execute();
    }

    #[Test]
    public function it_refuses_a_type_of_another_account(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->expectException(ModelNotFoundException::class);

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $this->contactOn($vault, 'Jim'),
            lifeEventType: $this->lifeEventTypeAsking(User::factory()->create(), 'Merger'),
            happenedOn: CarbonImmutable::parse('2026-03-01'),
        )->execute();
    }

    #[Test]
    public function it_refuses_a_type_that_can_no_longer_be_chosen(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $lifeEventType = $this->lifeEventTypeAsking($user, 'Fun run');
        $lifeEventType->update(['is_active' => false]);

        $this->expectException(LifeEventTypeIsNotAvailable::class);

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $this->contactOn($vault, 'Michael'),
            lifeEventType: $lifeEventType,
            happenedOn: CarbonImmutable::parse('2026-03-01'),
        )->execute();
    }

    #[Test]
    public function it_records_the_group_the_life_event_belongs_to(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $group = Group::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'name' => 'Party planning committee']);
        $angela = $this->contactOn($vault, 'Angela');
        $phyllis = $this->contactOn($vault, 'Phyllis');

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $angela,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Party'),
            happenedOn: CarbonImmutable::parse('2026-10-31'),
            title: 'Halloween party',
            participants: [$phyllis],
            createdFrom: LifeEventSourceEnum::Group,
            group: $group,
        )->execute();

        $this->assertDatabaseHas('life_events', [
            'id' => $lifeEvent->id,
            'group_id' => $group->id,
            'created_from' => 'group',
            'participant_count' => 2,
        ]);
    }

    #[Test]
    public function it_leaves_the_group_empty_when_none_is_given(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $this->contactOn($vault, 'Kevin'),
            lifeEventType: $this->lifeEventTypeAsking($user, 'Chili'),
            happenedOn: CarbonImmutable::parse('2026-10-31'),
        )->execute();

        $this->assertNull($lifeEvent->group_id);
    }

    #[Test]
    public function it_refuses_a_group_of_another_vault(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $otherVault = Vault::factory()->create(['account_id' => $user->account_id]);
        $group = Group::factory()->create(['account_id' => $user->account_id, 'vault_id' => $otherVault->id]);

        $this->expectException(ModelNotFoundException::class);

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $this->contactOn($vault, 'Oscar'),
            lifeEventType: $this->lifeEventTypeAsking($user, 'Party'),
            happenedOn: CarbonImmutable::parse('2026-10-31'),
            group: $group,
        )->execute();
    }

    #[Test]
    public function it_moves_last_in_touch_when_the_user_was_there_whatever_the_type_suggests(): void
    {
        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2026-11-20'));

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = $this->contactOn($vault, 'Jim');
        $marriage = $this->lifeEventTypeAsking($user, 'Marriage');
        $marriage->update(['updates_last_in_touch' => false]);

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $marriage,
            happenedOn: CarbonImmutable::parse('2026-11-02'),
            userWasThere: true,
        )->execute();

        $this->assertEquals('2026-11-02', $jim->refresh()->last_interaction_at?->toDateString());
    }

    #[Test]
    public function it_leaves_last_in_touch_alone_when_the_user_was_not_there(): void
    {
        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2026-11-20'));

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = $this->contactOn($vault, 'Jim');
        $dwight = $this->contactOn($vault, 'Dwight');

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Argument'),
            happenedOn: CarbonImmutable::parse('2026-11-11'),
            participants: [$dwight],
            userWasThere: false,
        )->execute();

        $this->assertDatabaseHas('life_events', [
            'id' => $lifeEvent->id,
            'user_was_there' => false,
        ]);

        foreach ([$jim, $dwight] as $person) {
            $person->refresh();

            $this->assertNull($person->last_interaction_at);
            $this->assertEquals('2026-11-11', $person->last_life_event_at?->toDateString());
        }
    }

    #[Test]
    public function it_leaves_last_in_touch_alone_for_a_life_event_still_to_come(): void
    {
        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2026-11-20'));

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = $this->contactOn($vault, 'Jim');

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Meal'),
            happenedOn: CarbonImmutable::parse('2026-11-27'),
        )->execute();

        $this->assertNull($jim->refresh()->last_interaction_at);
    }

    #[Test]
    public function it_keeps_a_later_last_in_touch_when_an_older_life_event_is_recorded(): void
    {
        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2026-11-20'));

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = $this->contactOn($vault, 'Jim');
        $jim->update(['last_interaction_at' => '2026-11-03']);

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Call'),
            happenedOn: CarbonImmutable::parse('2026-10-01'),
        )->execute();

        $this->assertEquals('2026-11-03', $jim->refresh()->last_interaction_at?->toDateString());
    }

    #[Test]
    public function it_adds_the_users_own_contact_last_when_the_user_was_there(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $michael = $this->meOn($vault);
        $jim = $this->contactOn($vault, 'Jim');
        $pam = $this->contactOn($vault, 'Pam');

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Lunch'),
            happenedOn: CarbonImmutable::parse('2026-10-10'),
            participants: [$pam],
            userWasThere: true,
        )->execute();

        $this->assertDatabaseHas('life_events', ['id' => $lifeEvent->id, 'user_was_there' => true, 'participant_count' => 3]);
        $this->assertDatabaseHas('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $michael->id, 'position' => 2]);
        $this->assertEquals(1, $michael->refresh()->life_event_count);
        $this->assertEquals('2026-10-10', $michael->last_life_event_at?->toDateString());
    }

    #[Test]
    public function it_leaves_the_users_own_contact_out_when_the_user_was_not_there(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $michael = $this->meOn($vault);
        $jim = $this->contactOn($vault, 'Jim');

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Lunch'),
            happenedOn: CarbonImmutable::parse('2026-10-10'),
            participants: [$michael],
            userWasThere: false,
        )->execute();

        $this->assertDatabaseHas('life_events', ['id' => $lifeEvent->id, 'user_was_there' => false, 'participant_count' => 1]);
        $this->assertDatabaseMissing('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $michael->id]);
        $this->assertEquals(0, $michael->refresh()->life_event_count);
    }

    #[Test]
    public function it_takes_the_user_as_there_when_nobody_said_and_their_own_contact_is_among_the_people(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $michael = $this->meOn($vault);
        $jim = $this->contactOn($vault, 'Jim');

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Lunch'),
            happenedOn: CarbonImmutable::parse('2026-10-10'),
            participants: [$michael],
        )->execute();

        $this->assertTrue($lifeEvent->user_was_there);
        $this->assertDatabaseHas('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $michael->id, 'position' => 1]);
    }

    #[Test]
    public function it_takes_the_user_as_there_when_nobody_said_and_the_life_event_is_about_them(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $michael = $this->meOn($vault);

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $michael,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Reflection'),
            happenedOn: CarbonImmutable::parse('2026-10-10'),
        )->execute();

        $this->assertTrue($lifeEvent->user_was_there);
        $this->assertDatabaseHas('life_events', ['id' => $lifeEvent->id, 'participant_count' => 1]);
    }

    #[Test]
    public function it_takes_the_user_as_absent_when_nobody_said_and_their_own_contact_is_not_among_the_people(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $michael = $this->meOn($vault);
        $jim = $this->contactOn($vault, 'Jim');

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Lunch'),
            happenedOn: CarbonImmutable::parse('2026-10-10'),
        )->execute();

        $this->assertFalse($lifeEvent->user_was_there);
        $this->assertDatabaseMissing('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $michael->id]);
    }

    #[Test]
    public function it_refuses_to_say_the_user_missed_a_life_event_about_their_own_contact(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $michael = $this->meOn($vault);

        $this->expectException(AuthorizationException::class);
        $this->expectExceptionMessage('This is the contact that represents you, so you were there.');

        try {
            new CreateLifeEvent(
                user: $user,
                vault: $vault,
                contact: $michael,
                lifeEventType: $this->lifeEventTypeAsking($user, 'Reflection'),
                happenedOn: CarbonImmutable::parse('2026-10-10'),
                userWasThere: false,
            )->execute();
        } finally {
            $this->assertDatabaseCount('life_events', 0);
        }
    }

    private function meOn(Vault $vault): Contact
    {
        return Contact::factory()->me()->create([
            'account_id' => $vault->account_id,
            'vault_id' => $vault->id,
            'first_name' => 'Michael',
            'life_event_count' => 0,
            'last_life_event_at' => null,
            'last_interaction_at' => null,
        ]);
    }

    #[Test]
    public function it_takes_the_suggestion_of_the_type_only_when_asked_and_only_when_somebody_else_was_there(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $jim = $this->contactOn($vault, 'Jim');
        $meal = $this->lifeEventTypeAsking($user, 'Meal');
        $meal->update(['is_in_person' => true]);

        $record = fn (bool $wasThere, ?bool $answer, bool $suggest): ?bool => new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $meal,
            happenedOn: CarbonImmutable::parse('2026-07-03'),
            userWasThere: $wasThere,
            inPerson: $answer,
            suggestInPerson: $suggest,
        )->execute()->is_in_person;

        $this->assertTrue($record(true, null, true));
        $this->assertNull($record(true, null, false));
        $this->assertFalse($record(true, false, false));
        $this->assertNull($record(true, null, false));
        $this->assertNull($record(false, null, true));
    }

    #[Test]
    public function it_refuses_to_say_it_was_in_person_when_the_user_was_not_there_with_somebody_else(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $jim = $this->contactOn($vault, 'Jim');
        $meal = $this->lifeEventTypeAsking($user, 'Meal');

        $this->expectException(LifeEventCannotBeInPerson::class);

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $meal,
            happenedOn: CarbonImmutable::parse('2026-07-03'),
            userWasThere: false,
            inPerson: true,
        )->execute();
    }

    #[Test]
    public function it_records_a_period_and_drops_an_end_on_the_first_day(): void
    {
        Queue::fake();

        $this->assertEquals('2026-07-06', $this->recordFrom('2026-07-03', '2026-07-06')->ended_on?->toDateString());
        $this->assertNull($this->recordFrom('2026-07-03', '2026-07-03')->ended_on);
    }

    #[Test]
    public function it_refuses_an_end_before_the_start(): void
    {
        Queue::fake();

        $this->expectException(LifeEventPeriodIsInvalid::class);

        $this->recordFrom('2026-07-03', '2026-07-02');
    }

    #[Test]
    public function it_keeps_an_imported_life_event_and_drops_its_end_before_the_start(): void
    {
        Queue::fake();

        $this->assertNull($this->recordFrom('2026-07-03', '2026-07-02', LifeEventSourceEnum::Import)->ended_on);
    }

    private function recordFrom(string $start, string $end, LifeEventSourceEnum $createdFrom = LifeEventSourceEnum::Contact): LifeEvent
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $this->contactOn($vault, 'Jim'),
            lifeEventType: $this->lifeEventTypeAsking($user, 'Trip'),
            happenedOn: CarbonImmutable::parse($start),
            createdFrom: $createdFrom,
            endedOn: CarbonImmutable::parse($end),
        )->execute();
    }

    private function contactOn(Vault $vault, string $firstName): Contact
    {
        return Contact::factory()->create([
            'account_id' => $vault->account_id,
            'vault_id' => $vault->id,
            'first_name' => $firstName,
            'life_event_count' => 0,
            'last_life_event_at' => null,
            'last_interaction_at' => null,
        ]);
    }
}
