<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateLifeEvent;
use App\Actions\ReplaceLifeEventTypeFields;
use App\Actions\UpdateLifeEvent;
use App\Enums\DatePrecisionEnum;
use App\Enums\FieldTypeEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\FieldIsRequired;
use App\Exceptions\LifeEventPeriodIsInvalid;
use App\Exceptions\LifeEventTypeIsNotAvailable;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Group;
use App\Models\LifeEvent;
use App\Models\LifeEventType;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UpdateLifeEventTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_corrects_what_happened_and_when(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $call = $this->lifeEventTypeAsking($user, 'Call', ['Channel' => FieldTypeEnum::Text]);
        $channel = $call->structure->publishedVersion->inputFields()->firstOrFail();
        $lifeEvent = $this->record($user, $vault, $jim, $call, values: [$channel->id => 'Mobile']);

        $this->update($user, $vault, $jim, $lifeEvent, $call, '2026-08-30', title: 'Call about the move', values: [$channel->id => 'Landline']);

        $this->assertEquals('2026-08-30', $lifeEvent->refresh()->happened_on->toDateString());
        $this->assertEquals('Call about the move', $lifeEvent->title);
        $this->assertDatabaseHas('field_values', ['valuable_id' => $lifeEvent->id, 'value_string' => 'Landline']);
        $this->assertEquals('2026-08-30', $jim->refresh()->last_life_event_at?->toDateString());
        $this->assertEquals('2026-08-30', $jim->last_interaction_at?->toDateString());

        Queue::assertPushedOn('low', LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::LifeEventUpdate);
    }

    #[Test]
    public function it_takes_last_in_touch_back_when_the_user_was_not_there_after_all(): void
    {
        Queue::fake();

        [$user, $vault, $jim, $pam] = $this->office();
        $lunch = $this->lifeEventTypeAsking($user, 'Lunch');
        $lifeEvent = $this->record($user, $vault, $jim, $lunch, participants: [$pam]);

        $this->update($user, $vault, $jim, $lifeEvent, $lunch, '2026-06-01', participants: [$pam], userWasThere: false);

        $this->assertFalse($lifeEvent->refresh()->user_was_there);
        $this->assertNull($jim->refresh()->last_interaction_at);
        $this->assertNull($pam->refresh()->last_interaction_at);

        $this->update($user, $vault, $jim, $lifeEvent, $lunch, '2026-06-01', participants: [$pam]);

        $this->assertTrue($lifeEvent->refresh()->user_was_there);
        $this->assertEquals('2026-06-01', $jim->refresh()->last_interaction_at?->toDateString());
        $this->assertEquals('2026-06-01', $pam->refresh()->last_interaction_at?->toDateString());
    }

    #[Test]
    public function it_keeps_clears_or_replaces_the_answer_and_drops_it_with_the_user(): void
    {
        Queue::fake();

        [$user, $vault, $jim, $pam] = $this->office();
        $lunch = $this->lifeEventTypeAsking($user, 'Lunch');
        $call = $this->lifeEventTypeAsking($user, 'Call');
        $lifeEvent = $this->record($user, $vault, $jim, $lunch, participants: [$pam]);
        $lifeEvent->update(['is_in_person' => true]);

        $edit = fn (array $arguments = []): LifeEvent => new UpdateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEvent: $lifeEvent,
            lifeEventType: $arguments['type'] ?? $lunch,
            happenedOn: CarbonImmutable::parse('2026-06-01'),
            userWasThere: $arguments['wasThere'] ?? true,
            participants: [$pam],
            changesInPerson: $arguments['changes'] ?? false,
            inPerson: $arguments['answer'] ?? null,
        )->execute();

        $this->assertTrue($edit()->is_in_person);
        $this->assertTrue($edit(['type' => $call])->is_in_person);
        $this->assertFalse($edit(['changes' => true, 'answer' => false])->is_in_person);
        $this->assertNull($edit(['changes' => true, 'answer' => null])->is_in_person);

        $edit(['changes' => true, 'answer' => true]);
        $this->assertNull($edit(['wasThere' => false])->is_in_person);
        $this->assertNull($edit()->is_in_person);
    }

    #[Test]
    public function it_keeps_replaces_or_removes_the_end_date(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $trip = $this->lifeEventTypeAsking($user, 'Trip');
        $lifeEvent = $this->record($user, $vault, $jim, $trip);
        $lifeEvent->update(['ended_on' => '2026-06-04']);

        $this->assertEquals('2026-06-04', $this->changePeriod($user, $jim, $lifeEvent, '2026-06-01')->ended_on?->toDateString());
        $this->assertEquals('2026-06-04', $this->changePeriod($user, $jim, $lifeEvent, '2026-06-01', type: $this->lifeEventTypeAsking($user, 'Visit'))->ended_on?->toDateString());
        $this->assertEquals('2026-06-03', $this->changePeriod($user, $jim, $lifeEvent, '2026-06-01', true, '2026-06-03')->ended_on?->toDateString());
        $this->assertNull($this->changePeriod($user, $jim, $lifeEvent, '2026-06-03')->ended_on);

        $lifeEvent->update(['ended_on' => '2026-06-04']);

        $this->assertNull($this->changePeriod($user, $jim, $lifeEvent, '2026-06-01', true)->ended_on);
    }

    #[Test]
    public function it_refuses_a_start_after_the_end_it_keeps(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $lifeEvent = $this->record($user, $vault, $jim, $this->lifeEventTypeAsking($user, 'Trip'));
        $lifeEvent->update(['ended_on' => '2026-06-04']);

        try {
            $this->changePeriod($user, $jim, $lifeEvent, '2026-06-05');
            $this->fail('The start was moved after the end.');
        } catch (LifeEventPeriodIsInvalid) {
            $this->assertEquals('2026-06-01', $lifeEvent->refresh()->happened_on->toDateString());
            $this->assertEquals('2026-06-04', $lifeEvent->ended_on?->toDateString());
        }
    }

    #[Test]
    public function it_only_keeps_or_removes_the_end_of_a_date_less_precise_than_the_day(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $lifeEvent = $this->record($user, $vault, $jim, $this->lifeEventTypeAsking($user, 'Trip'));
        $lifeEvent->update(['date_precision' => DatePrecisionEnum::Month, 'ended_on' => '2026-08-01']);

        $this->assertEquals('2026-08-01', $this->changePeriod($user, $jim, $lifeEvent, '2026-06-01', true, '2026-08-01')->ended_on?->toDateString());

        try {
            $this->changePeriod($user, $jim, $lifeEvent, '2026-06-01', true, '2026-09-01');
            $this->fail('A new end was accepted.');
        } catch (LifeEventPeriodIsInvalid) {
            $this->assertNull($this->changePeriod($user, $jim, $lifeEvent, '2026-06-01', true)->ended_on);
        }
    }

    #[Test]
    public function it_recounts_everybody_added_or_taken_off(): void
    {
        Queue::fake();

        [$user, $vault, $jim, $pam, $dwight] = $this->office();
        $call = $this->lifeEventTypeAsking($user, 'Call');
        $lifeEvent = $this->record($user, $vault, $jim, $call, participants: [$pam]);

        $this->update($user, $vault, $jim, $lifeEvent, $call, '2026-07-03', participants: [$dwight]);

        $this->assertEquals(0, $pam->refresh()->life_event_count);
        $this->assertNull($pam->last_life_event_at);
        $this->assertNull($pam->last_interaction_at);
        $this->assertEquals('2026-07-03', $dwight->refresh()->last_interaction_at?->toDateString());
        $this->assertEquals(1, $dwight->life_event_count);
        $this->assertEquals(1, $jim->refresh()->life_event_count);
        $this->assertEquals(2, $lifeEvent->refresh()->participant_count);
        $this->assertDatabaseHas('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $jim->id, 'position' => 0]);
    }

    #[Test]
    public function it_keeps_a_participant_whose_contact_is_in_the_trash(): void
    {
        Queue::fake();

        [$user, $vault, $jim, $pam] = $this->office();
        $call = $this->lifeEventTypeAsking($user, 'Call');
        $lifeEvent = $this->record($user, $vault, $jim, $call, participants: [$pam]);

        $pam->delete();

        $this->update($user, $vault, $jim, $lifeEvent, $call, '2026-07-03');

        $this->assertDatabaseHas('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $pam->id]);
        $this->assertEquals(2, $lifeEvent->refresh()->participant_count);
    }

    #[Test]
    public function it_keeps_the_fields_it_was_written_with_when_the_type_stays(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $call = $this->lifeEventTypeAsking($user, 'Call', ['Channel' => FieldTypeEnum::Text]);
        $lifeEvent = $this->record($user, $vault, $jim, $call);
        $recordedOn = $lifeEvent->structure_version_id;
        $this->republish($user, $call, ['Channel', 'Mood']);

        $this->update($user, $vault, $jim, $lifeEvent, $call->refresh(), '2026-07-03');

        $this->assertEquals($recordedOn, $lifeEvent->refresh()->structure_version_id);
    }

    #[Test]
    public function it_leaves_every_value_alone_when_it_is_given_none(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $call = $this->lifeEventTypeAsking($user, 'Call', ['Channel' => FieldTypeEnum::Text]);
        $channel = $call->structure->publishedVersion->inputFields()->firstOrFail();
        $lifeEvent = $this->record($user, $vault, $jim, $call, values: [$channel->id => 'Mobile']);

        $this->update($user, $vault, $jim, $lifeEvent, $call, '2026-08-30', values: null);

        $this->assertEquals('2026-08-30', $lifeEvent->refresh()->happened_on->toDateString());
        $this->assertDatabaseHas('field_values', ['valuable_id' => $lifeEvent->id, 'field_id' => $channel->id, 'value_string' => 'Mobile']);
    }

    #[Test]
    public function it_leaves_a_kept_field_alone_when_it_replaces_the_values(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $call = $this->lifeEventTypeAsking($user, 'Call', ['Channel' => FieldTypeEnum::Text, 'Topic' => FieldTypeEnum::Text]);
        [$channel, $topic] = $call->structure->publishedVersion->inputFields()->all();
        $lifeEvent = $this->record($user, $vault, $jim, $call, values: [$channel->id => 'Mobile', $topic->id => 'Scott’s Tots']);

        $this->update($user, $vault, $jim, $lifeEvent, $call, '2026-08-30', values: [$channel->id => 'Landline'], keptFieldIds: [$topic->id]);

        $this->assertDatabaseHas('field_values', ['valuable_id' => $lifeEvent->id, 'field_id' => $channel->id, 'value_string' => 'Landline']);
        $this->assertDatabaseHas('field_values', ['valuable_id' => $lifeEvent->id, 'field_id' => $topic->id, 'value_string' => 'Scott’s Tots']);
    }

    #[Test]
    public function it_refuses_a_required_field_of_a_new_type_when_it_is_given_no_values(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $call = $this->lifeEventTypeAsking($user, 'Call');
        $meal = $this->lifeEventTypeAsking($user, 'Meal');
        new ReplaceLifeEventTypeFields(
            user: $user,
            lifeEventType: $meal,
            groups: [],
            fields: [[
                'key' => null,
                'group' => '',
                'label' => 'Dish',
                'type' => FieldTypeEnum::Text->value,
                'is_required' => true,
                'help_text' => null,
                'settings' => [],
                'choices' => [],
            ]],
        )->execute();
        $meal->refresh();
        $lifeEvent = $this->record($user, $vault, $jim, $call);

        $this->expectException(FieldIsRequired::class);

        $this->update($user, $vault, $jim, $lifeEvent, $meal, '2026-07-03', values: null);
    }

    #[Test]
    public function it_moves_to_the_fields_of_another_type_and_lets_the_old_values_go(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $call = $this->lifeEventTypeAsking($user, 'Call', ['Channel' => FieldTypeEnum::Text]);
        $meal = $this->lifeEventTypeAsking($user, 'Meal', ['Dish' => FieldTypeEnum::Text]);
        $channel = $call->structure->publishedVersion->inputFields()->firstOrFail();
        $lifeEvent = $this->record($user, $vault, $jim, $call, values: [$channel->id => 'Mobile']);

        $this->update($user, $vault, $jim, $lifeEvent, $meal, '2026-07-03');

        $this->assertEquals($meal->id, $lifeEvent->refresh()->life_event_type_id);
        $this->assertEquals($meal->structure->published_version_id, $lifeEvent->structure_version_id);
        $this->assertDatabaseMissing('field_values', ['valuable_id' => $lifeEvent->id, 'field_id' => $channel->id]);
        $this->assertEquals(0, $call->structure->publishedVersion->refresh()->record_count);
        $this->assertEquals(1, $meal->structure->publishedVersion->refresh()->record_count);
    }

    #[Test]
    public function it_lets_a_file_go_when_its_field_is_removed(): void
    {
        Queue::fake();
        Storage::fake('local');

        [$user, $vault, $jim] = $this->office();
        $party = $this->lifeEventTypeAsking($user, 'Party', ['Invitation' => FieldTypeEnum::File]);
        $invitation = $party->structure->publishedVersion->inputFields()->firstOrFail();
        $lifeEvent = $this->record($user, $vault, $jim, $party, values: [$invitation->id => UploadedFile::fake()->create('invitation.pdf', 4, 'application/pdf')]);

        $this->update($user, $vault, $jim, $lifeEvent, $party, '2026-07-03', removedFieldIds: [$invitation->id]);

        $this->assertDatabaseMissing('field_values', ['valuable_id' => $lifeEvent->id, 'field_id' => $invitation->id]);
    }

    #[Test]
    public function it_lets_a_file_sent_empty_go_when_asked(): void
    {
        Queue::fake();
        Storage::fake('local');

        [$user, $vault, $jim] = $this->office();
        $party = $this->lifeEventTypeAsking($user, 'Party', ['Invitation' => FieldTypeEnum::File]);
        $invitation = $party->structure->publishedVersion->inputFields()->firstOrFail();
        $lifeEvent = $this->record($user, $vault, $jim, $party, values: [$invitation->id => UploadedFile::fake()->create('invitation.pdf', 4, 'application/pdf')]);

        $this->update($user, $vault, $jim, $lifeEvent, $party, '2026-07-03', values: [$invitation->id => null], removesAFileSentEmpty: true);

        $this->assertDatabaseMissing('field_values', ['valuable_id' => $lifeEvent->id, 'field_id' => $invitation->id]);
    }

    #[Test]
    public function it_keeps_a_type_that_was_switched_off_since(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $fax = $this->lifeEventTypeAsking($user, 'Fax');
        $lifeEvent = $this->record($user, $vault, $jim, $fax);
        $fax->update(['is_active' => false]);

        $this->update($user, $vault, $jim, $lifeEvent, $fax, '2026-07-03');

        $this->assertEquals('2026-07-03', $lifeEvent->refresh()->happened_on->toDateString());
    }

    #[Test]
    public function it_refuses_a_new_type_that_was_switched_off(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $lifeEvent = $this->record($user, $vault, $jim, $this->lifeEventTypeAsking($user, 'Call'));
        $fax = $this->lifeEventTypeAsking($user, 'Fax');
        $fax->update(['is_active' => false]);

        $this->expectException(LifeEventTypeIsNotAvailable::class);

        $this->update($user, $vault, $jim, $lifeEvent, $fax, '2026-07-03');
    }

    #[Test]
    public function it_keeps_the_group_the_life_event_was_recorded_on(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $call = $this->lifeEventTypeAsking($user, 'Call');
        $lifeEvent = $this->record($user, $vault, $jim, $call);
        $group = Group::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $lifeEvent->update(['group_id' => $group->id]);

        $this->update($user, $vault, $jim, $lifeEvent, $call, '2026-08-30');

        $this->assertEquals($group->id, $lifeEvent->refresh()->group_id);
    }

    #[Test]
    public function it_adds_the_users_own_contact_when_the_user_was_there_after_all(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $michael = Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael']);
        $lunch = $this->lifeEventTypeAsking($user, 'Lunch');
        $lifeEvent = $this->record($user, $vault, $jim, $lunch);

        $this->update($user, $vault, $jim, $lifeEvent, $lunch, '2026-06-01', userWasThere: true);

        $this->assertDatabaseHas('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $michael->id, 'position' => 1]);
        $this->assertEquals(2, $lifeEvent->refresh()->participant_count);
        $this->assertEquals(1, $michael->refresh()->life_event_count);
    }

    #[Test]
    public function it_takes_the_users_own_contact_off_when_the_user_was_not_there_after_all(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $michael = Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael']);
        $lunch = $this->lifeEventTypeAsking($user, 'Lunch');
        $lifeEvent = $this->record($user, $vault, $jim, $lunch, participants: [$michael]);

        $this->update($user, $vault, $jim, $lifeEvent, $lunch, '2026-06-01', participants: [$michael], userWasThere: false);

        $this->assertDatabaseMissing('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $michael->id]);
        $this->assertEquals(1, $lifeEvent->refresh()->participant_count);
        $this->assertEquals(0, $michael->refresh()->life_event_count);
        $this->assertNull($michael->last_life_event_at);
        $this->assertNull($michael->last_interaction_at);
    }

    #[Test]
    public function it_records_the_absence_when_the_first_participant_is_in_the_trash(): void
    {
        Queue::fake();

        [$user, $vault, $jim, $pam] = $this->office();
        $lunch = $this->lifeEventTypeAsking($user, 'Lunch');
        $lifeEvent = $this->record($user, $vault, $pam, $lunch, participants: [$jim]);

        $pam->delete();

        $this->update($user, $vault, $jim, $lifeEvent, $lunch, '2026-06-01', userWasThere: false);

        $this->assertFalse($lifeEvent->refresh()->user_was_there);
        $this->assertDatabaseHas('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $pam->id, 'position' => 0]);
    }

    #[Test]
    public function it_refuses_to_say_the_user_missed_a_life_event_about_their_own_contact(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->office();
        $michael = Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael']);
        $lunch = $this->lifeEventTypeAsking($user, 'Lunch');
        $lifeEvent = $this->record($user, $vault, $michael, $lunch, participants: [$jim]);

        $this->expectException(AuthorizationException::class);

        try {
            $this->update($user, $vault, $jim, $lifeEvent, $lunch, '2026-06-01', userWasThere: false);
        } finally {
            $this->assertTrue($lifeEvent->refresh()->user_was_there);
        }
    }

    /** @return array{0: User, 1: Vault, 2: Contact, 3: Contact, 4: Contact} */
    private function office(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $person = fn (string $name): Contact => Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => $name]);

        return [$user, $vault, $person('Jim'), $person('Pam'), $person('Dwight')];
    }

    /** @param  list<string>  $labels */
    private function changePeriod(User $user, Contact $contact, LifeEvent $lifeEvent, string $start, bool $changesEndedOn = false, ?string $end = null, ?LifeEventType $type = null): LifeEvent
    {
        return new UpdateLifeEvent(
            user: $user,
            vault: $contact->vault,
            contact: $contact,
            lifeEvent: $lifeEvent,
            lifeEventType: $type ?? $lifeEvent->lifeEventType,
            happenedOn: CarbonImmutable::parse($start),
            userWasThere: true,
            changesEndedOn: $changesEndedOn,
            endedOn: $end === null ? null : CarbonImmutable::parse($end),
        )->execute();
    }

    private function republish(User $user, LifeEventType $type, array $labels): void
    {
        new ReplaceLifeEventTypeFields(
            user: $user,
            lifeEventType: $type,
            groups: [],
            fields: array_map(fn (string $label): array => [
                'key' => null,
                'group' => '',
                'label' => $label,
                'type' => FieldTypeEnum::Text->value,
                'is_required' => false,
                'help_text' => null,
                'settings' => [],
                'choices' => [],
            ], $labels),
        )->execute();
    }

    /**
     * @param  list<Contact>  $participants
     * @param  array<int, mixed>  $values
     */
    private function record(User $user, Vault $vault, Contact $contact, LifeEventType $type, array $participants = [], array $values = []): LifeEvent
    {
        return new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $contact,
            lifeEventType: $type,
            happenedOn: CarbonImmutable::parse('2026-06-01'),
            participants: $participants,
            values: $values,
        )->execute();
    }

    /**
     * @param  list<Contact>  $participants
     * @param  array<int, mixed>|null  $values
     * @param  array<int, int>  $removedFieldIds
     * @param  array<int, int>  $keptFieldIds
     */
    private function update(User $user, Vault $vault, Contact $contact, LifeEvent $lifeEvent, LifeEventType $type, string $on, ?string $title = null, array $participants = [], ?array $values = [], array $removedFieldIds = [], array $keptFieldIds = [], bool $userWasThere = true, bool $removesAFileSentEmpty = false): LifeEvent
    {
        return new UpdateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $contact,
            lifeEvent: $lifeEvent,
            lifeEventType: $type,
            happenedOn: CarbonImmutable::parse($on),
            userWasThere: $userWasThere,
            title: $title,
            participants: $participants,
            values: $values,
            removedFieldIds: $removedFieldIds,
            keptFieldIds: $keptFieldIds,
            removesAFileSentEmpty: $removesAFileSentEmpty,
        )->execute();
    }
}
