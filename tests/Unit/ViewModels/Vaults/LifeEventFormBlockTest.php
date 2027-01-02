<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Actions\CreateLifeEvent;
use App\Actions\ReplaceLifeEventTypeFields;
use App\Enums\DatePrecisionEnum;
use App\Enums\FieldTypeEnum;
use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\LifeEventCategory;
use App\Models\LifeEventParticipant;
use App\Models\LifeEventType;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\LifeEventFormBlock;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LifeEventFormBlockTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lists_the_active_categories_and_types_in_their_order(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $work = LifeEventCategory::factory()->create(['account_id' => $user->account_id, 'name' => 'Work', 'position' => 2]);
        $home = LifeEventCategory::factory()->create(['account_id' => $user->account_id, 'name' => 'Home', 'position' => 1]);
        LifeEventCategory::factory()->create(['account_id' => $user->account_id, 'name' => 'Retired', 'is_active' => false]);
        LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $work->id, 'name' => 'Sales call', 'position' => 2]);
        LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $work->id, 'name' => 'Meeting', 'position' => 1]);
        LifeEventType::factory()->inactive()->create(['account_id' => $user->account_id, 'life_event_category_id' => $work->id, 'name' => 'Fax']);
        LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $home->id, 'name' => 'Move']);

        $categories = $this->block($user, $vault, $jim)->categories();

        $this->assertEquals(['Home', 'Work'], array_column($categories, 'name'));
        $this->assertEquals(['Meeting', 'Sales call'], array_column($categories[1]['types'], 'name'));
        $this->assertEquals(2, $categories[1]['typeCount']);
    }

    #[Test]
    public function it_suggests_the_first_types_in_the_order_of_the_settings(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $home = LifeEventCategory::factory()->create(['account_id' => $user->account_id, 'position' => 2]);
        $friends = LifeEventCategory::factory()->create(['account_id' => $user->account_id, 'position' => 1]);

        foreach (['Move', 'Wedding'] as $position => $name) {
            LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $home->id, 'name' => $name, 'position' => $position + 1]);
        }

        foreach (['Call', 'Meal', 'Visit', 'Message', 'Party'] as $position => $name) {
            LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $friends->id, 'name' => $name, 'position' => $position + 1]);
        }

        $suggested = $this->block($user, $vault, $jim)->suggestedTypes();

        $this->assertEquals(['Call', 'Meal', 'Visit', 'Message', 'Party', 'Move'], array_column($suggested, 'name'));
    }

    #[Test]
    public function it_suggests_nothing_when_every_type_already_fits(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $category = LifeEventCategory::factory()->create(['account_id' => $user->account_id]);
        LifeEventType::factory()->count(LifeEventFormBlock::SUGGESTED_TYPE_LIMIT)->create(['account_id' => $user->account_id, 'life_event_category_id' => $category->id]);

        $this->assertSame([], $this->block($user, $vault, $jim)->suggestedTypes());
    }

    #[Test]
    public function it_leaves_the_catalogue_of_types_to_the_page_that_asks_for_the_panel(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $work = LifeEventCategory::factory()->create(['account_id' => $user->account_id, 'name' => 'Work']);
        LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $work->id, 'name' => 'Sales call']);

        $closed = $this->block($user, $vault, $jim)->projection();

        $this->assertFalse($this->block($user, $vault, $jim)->isRendered());
        $this->assertFalse($closed['open']);
        $this->assertEquals([], $closed['types']);
        $this->assertEquals(route('contacts.lifeEvents.new', ['vault' => $vault, 'contact' => $jim]), $closed['newUrl']);

        $askedFor = new LifeEventFormBlock(user: $user, vault: $vault, contact: $jim, isAskedFor: true);
        $projection = $askedFor->projection();

        $this->assertTrue($askedFor->isRendered());
        $this->assertTrue($projection['open']);
        $this->assertEquals('pick', $projection['step']);
        $this->assertEquals(['Sales call'], array_column($projection['types'], 'name'));
        $this->assertNull($projection['newUrl']);
    }

    #[Test]
    public function it_reopens_where_the_reader_was_when_the_form_came_back_refused(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $call = $this->lifeEventTypeAsking($user, 'Call', ['Channel' => FieldTypeEnum::Text]);
        $pam = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Pam', 'last_name' => 'Beesly']);
        $channel = $call->structure->publishedVersion->inputFields()->firstOrFail();

        $this->withOldInput([
            'life_event_type_id' => (string) $call->id,
            'participants' => [(string) $pam->id],
            'title' => 'Call about the wedding',
            'fields' => [$channel->id => 'Phone'],
        ]);

        $projection = $this->block($user, $vault, $jim)->projection();

        $this->assertEquals('details', $projection['step']);
        $this->assertTrue($projection['open']);
        $this->assertNull($projection['newUrl']);
        $this->assertEquals('Call', $projection['type']['name']);
        $this->assertEquals([['id' => $pam->id, 'name' => 'Pam Beesly']], $projection['people']);
        $this->assertEquals(['title', "field-{$channel->id}"], $projection['openPieces']);
        $this->assertEquals('Phone', $this->block($user, $vault, $jim)->fieldsOf($call)[0]['rawValue']?->value_string);
    }

    #[Test]
    public function it_brings_back_a_choice_as_the_id_it_names_when_the_form_is_refused(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $meal = $this->lifeEventTypeAsking($user, 'Meal', ['Occasion' => FieldTypeEnum::Radio, 'Dish' => FieldTypeEnum::Select]);
        [$occasion, $dish] = $meal->structure->publishedVersion->inputFields()->all();

        $this->withOldInput([
            'life_event_type_id' => (string) $meal->id,
            'fields' => [$occasion->id => '42', $dish->id => ''],
        ]);

        $fields = $this->block($user, $vault, $jim)->fieldsOf($meal);

        $this->assertSame(42, $fields[0]['rawValue']?->value_list_item_id);
        $this->assertNull($fields[1]['rawValue']?->value_list_item_id);
    }

    #[Test]
    public function it_does_not_bring_back_somebody_from_another_vault(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $stamford = Vault::factory()->create(['account_id' => $user->account_id]);
        $karen = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $stamford->id]);

        $this->withOldInput(['participants' => [(string) $karen->id]]);

        $this->assertEquals([], $this->block($user, $vault, $jim)->oldParticipants());
    }

    #[Test]
    public function it_lists_the_people_in_the_order_they_were_chosen(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $pam = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Pam', 'last_name' => 'Beesly']);
        $dwight = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Dwight', 'last_name' => 'Schrute']);

        $this->withOldInput(['participants' => [(string) $dwight->id, (string) $pam->id]]);

        $this->assertSame([
            ['id' => $dwight->id, 'name' => 'Dwight Schrute'],
            ['id' => $pam->id, 'name' => 'Pam Beesly'],
        ], $this->block($user, $vault, $jim)->oldParticipants());
    }

    #[Test]
    public function it_opens_filled_in_for_the_life_event_being_corrected(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $pam = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Pam', 'last_name' => 'Beesly']);
        $call = $this->lifeEventTypeAsking($user, 'Call', ['Channel' => FieldTypeEnum::Text, 'Mood' => FieldTypeEnum::Text]);
        [$channel] = $call->structure->publishedVersion->inputFields()->all();
        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $call,
            happenedOn: CarbonImmutable::parse('2026-08-30'),
            title: 'Call about the move',
            durationInMinutes: 90,
            participants: [$pam],
            values: [$channel->id => 'Mobile'],
            userWasThere: true,
        )->execute();

        $block = new LifeEventFormBlock(user: $user, vault: $vault, contact: $jim, lifeEvent: $lifeEvent);
        $projection = $block->projection();

        $this->assertTrue($projection['userWasThere']);
        $this->assertEquals(['unit' => 'minutes', 'amount' => '90'], $projection['duration']);

        $this->assertSame('put', $block->method());
        $this->assertEquals('details', $projection['step']);
        $this->assertEquals('2026-08-30', $projection['date']);
        $this->assertEquals([['id' => $pam->id, 'name' => 'Pam Beesly']], $projection['people']);
        $this->assertEquals(['title', 'duration_in_minutes', "field-{$channel->id}"], $projection['openPieces']);
        $this->assertSame('Call about the move', $block->pieceValue('title'));
        $this->assertEquals('Mobile', $block->fieldsOf($call)[0]['rawValue']?->value_string);
    }

    #[Test]
    public function it_offers_the_fields_the_life_event_was_written_with_after_its_type_changed(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $call = $this->lifeEventTypeAsking($user, 'Call', ['Channel' => FieldTypeEnum::Text]);
        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $call,
            happenedOn: CarbonImmutable::parse('2026-08-30'),
        )->execute();

        new ReplaceLifeEventTypeFields(user: $user, lifeEventType: $call, groups: [], fields: [])->execute();

        $block = new LifeEventFormBlock(user: $user, vault: $vault, contact: $jim, lifeEvent: $lifeEvent);

        $this->assertEquals(['Channel'], array_column($block->fieldsOf($call->refresh()), 'label'));
    }

    #[Test]
    public function it_records_for_the_contact_of_the_page_it_is_on(): void
    {
        [$user, $vault, $jim] = $this->jim();

        $block = $this->block($user, $vault, $jim);
        $projection = $block->projection();

        $this->assertFalse($block->choosesSubject());
        $this->assertEquals(route('contacts.lifeEvents.create', ['vault' => $vault, 'contact' => $jim]), $block->action());
        $this->assertEquals(route('contacts.lifeEvents.new', ['vault' => $vault, 'contact' => $jim]), $projection['newUrl']);
        $this->assertEquals(['id' => $jim->id, 'name' => 'Jim'], $projection['subject']);
    }

    #[Test]
    public function it_chooses_nobody_on_the_dashboard(): void
    {
        [$user, $vault, $michael] = $this->jim();

        $block = new LifeEventFormBlock(user: $user, vault: $vault, contact: $michael, choosesSubject: true);
        $projection = $block->projection();

        $this->assertTrue($block->choosesSubject());
        $this->assertEquals(route('vaults.lifeEvents.create', $vault), $block->action());
        $this->assertEquals(route('vaults.lifeEventCandidates.index', $vault), $projection['candidatesUrl']);
        $this->assertNull($projection['subject']);
        $this->assertSame('pick', $projection['step']);
    }

    #[Test]
    public function it_brings_back_the_person_chosen_on_the_dashboard_when_the_form_is_refused(): void
    {
        [$user, $vault, $michael] = $this->jim();
        $pam = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Pam', 'last_name' => 'Beesly']);

        $this->withOldInput(['contact_id' => (string) $pam->id, 'participants' => [(string) $michael->id]]);

        $projection = new LifeEventFormBlock(user: $user, vault: $vault, contact: $michael, choosesSubject: true)->projection();

        $this->assertEquals(['id' => $pam->id, 'name' => 'Pam'], $projection['subject']);
        $this->assertEquals([['id' => $michael->id, 'name' => $michael->name]], $projection['people']);
    }

    #[Test]
    public function it_does_not_bring_back_a_person_chosen_in_another_vault(): void
    {
        [$user, $vault, $michael] = $this->jim();
        $stamford = Vault::factory()->create(['account_id' => $user->account_id]);
        $karen = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $stamford->id]);

        $this->withOldInput(['contact_id' => (string) $karen->id]);

        $projection = new LifeEventFormBlock(user: $user, vault: $vault, contact: $michael, choosesSubject: true)->projection();

        $this->assertNull($projection['subject']);
    }

    #[Test]
    public function it_starts_a_new_life_event_as_something_the_user_was_not_at(): void
    {
        [$user, $vault, $jim] = $this->jim();

        $projection = $this->block($user, $vault, $jim)->projection();

        $this->assertFalse($projection['userWasThere']);
        $this->assertEquals(['unit' => 'hours', 'amount' => ''], $projection['duration']);
        $this->assertSame('Yes, I took part in this :type', $projection['copy']['tookPart']);
        $this->assertSame('No, someone told me about it', $projection['copy']['toldAbout']);
    }

    #[Test]
    public function it_lets_the_type_picked_suggest_whether_the_user_was_there_until_somebody_answers(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $category = LifeEventCategory::factory()->create(['account_id' => $user->account_id]);
        $meal = LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $category->id, 'name' => 'Meal', 'updates_last_in_touch' => true]);
        $marriage = LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $category->id, 'name' => 'Marriage', 'updates_last_in_touch' => false]);

        $new = new LifeEventFormBlock(user: $user, vault: $vault, contact: $jim, isAskedFor: true)->projection();
        $suggestions = collect($new['types'])->pluck('wasThere', 'id');

        $this->assertFalse($new['presenceTouched']);
        $this->assertTrue($suggestions[$meal->id]);
        $this->assertFalse($suggestions[$marriage->id]);

        $lifeEvent = LifeEvent::factory()->create(['vault_id' => $vault->id, 'life_event_type_id' => $marriage->id, 'user_was_there' => false]);
        LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_id' => $jim->id, 'position' => 0]);

        $old = new LifeEventFormBlock(user: $user, vault: $vault, contact: $jim, lifeEvent: $lifeEvent)->projection();

        $this->assertTrue($old['presenceTouched']);
    }

    #[Test]
    public function it_brings_back_whether_the_user_was_there_when_the_form_is_refused(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $call = $this->lifeEventTypeAsking($user, 'Call');

        $this->withOldInput(['life_event_type_id' => (string) $call->id, 'user_was_there' => '1', 'duration_in_minutes' => '120']);

        $projection = $this->block($user, $vault, $jim)->projection();

        $this->assertTrue($projection['userWasThere']);
        $this->assertEquals(['unit' => 'hours', 'amount' => '2'], $projection['duration']);
    }

    #[Test]
    public function it_locks_the_switch_on_with_its_reason_on_the_users_own_contact(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $michael = Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael']);

        $onMichael = $this->block($user, $vault, $michael);
        $onJim = $this->block($user, $vault, $jim);

        $this->assertSame('This is the contact that represents you, so you were there.', $onMichael->presenceRefusal());
        $this->assertTrue($onMichael->projection()['userWasThere']);
        $this->assertNull($onJim->presenceRefusal());
        $this->assertFalse($onJim->projection()['userWasThere']);
    }

    #[Test]
    public function it_locks_the_switch_when_correcting_a_life_event_about_the_user_from_another_page(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $michael = Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael']);
        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $michael,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Lunch'),
            happenedOn: CarbonImmutable::parse('2026-06-01'),
            participants: [$jim],
        )->execute();

        $block = new LifeEventFormBlock(user: $user, vault: $vault, contact: $jim, lifeEvent: $lifeEvent);

        $this->assertNotNull($block->presenceRefusal());
        $this->assertSame([], $block->oldParticipants());
    }

    #[Test]
    public function it_opens_on_the_end_date_saved_or_just_sent(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $trip = $this->lifeEventFor($jim, ['happened_on' => '2026-12-19', 'ended_on' => '2026-12-22']);
        $editing = fn (LifeEvent $lifeEvent): array => new LifeEventFormBlock(user: $user, vault: $vault, contact: $jim, lifeEvent: $lifeEvent)->projection()['period'];

        $this->assertSame('', $this->block($user, $vault, $jim)->projection()['period']['endDate']);
        $this->assertTrue($this->block($user, $vault, $jim)->projection()['period']['isOffered']);
        $this->assertSame('2026-12-22', $editing($trip)['endDate']);

        $this->withOldInput(['life_event_type_id' => (string) $trip->life_event_type_id, 'ended_on' => '2026-12-18']);
        $this->assertSame('2026-12-18', $editing($trip)['endDate']);

        $this->withOldInput(['life_event_type_id' => (string) $trip->life_event_type_id, 'ended_on' => null]);
        $this->assertSame('', $editing($trip)['endDate']);
    }

    #[Test]
    public function it_offers_no_end_date_on_a_less_precise_date_unless_it_holds_one(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $isOffered = fn (?string $endedOn): bool => new LifeEventFormBlock(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEvent: $this->lifeEventFor($jim, ['happened_on' => '2026-03-01', 'ended_on' => $endedOn, 'date_precision' => DatePrecisionEnum::Month]),
        )->projection()['period']['isOffered'];

        $this->assertFalse($isOffered(null));
        $this->assertTrue($isOffered('2026-05-01'));
    }

    #[Test]
    public function it_opens_a_duration_in_the_largest_unit_that_holds_it_whole(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $duration = fn (int $minutes): array => new LifeEventFormBlock(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEvent: $this->lifeEventFor($jim, ['duration_in_minutes' => $minutes]),
        )->projection()['duration'];

        $this->assertSame(['unit' => 'days', 'amount' => '3'], $duration(4320));
        $this->assertSame(['unit' => 'hours', 'amount' => '25'], $duration(1500));
        $this->assertSame(['unit' => 'minutes', 'amount' => '90'], $duration(90));
    }

    /** @param  array<string, mixed>  $attributes */
    private function lifeEventFor(Contact $contact, array $attributes): LifeEvent
    {
        $lifeEvent = LifeEvent::factory()->create(['vault_id' => $contact->vault_id, ...$attributes]);
        LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_id' => $contact->id]);

        return $lifeEvent;
    }

    /** @param  array<string, mixed>  $input */
    private function withOldInput(array $input): void
    {
        $session = $this->app['session.store'];
        $session->flashInput($input);

        request()->setLaravelSession($session);
    }

    /** @return array{0: User, 1: Vault, 2: Contact} */
    private function jim(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Jim']);

        return [$user, $vault, $jim];
    }

    #[Test]
    public function it_starts_a_new_life_event_on_what_its_type_suggests_and_an_old_one_on_what_is_saved(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $category = LifeEventCategory::factory()->create(['account_id' => $user->account_id]);
        $meal = LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $category->id, 'name' => 'Meal', 'is_in_person' => true]);
        $call = LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $category->id, 'name' => 'Call', 'is_in_person' => false]);
        LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $category->id, 'name' => 'Game']);

        $new = new LifeEventFormBlock(user: $user, vault: $vault, contact: $jim, isAskedFor: true)->projection()['meeting'];

        $this->assertFalse($new['touched']);
        $this->assertSame('yes', $new['suggestions']->{$meal->id});
        $this->assertSame('no', $new['suggestions']->{$call->id});

        $lifeEvent = LifeEvent::factory()->create(['vault_id' => $vault->id, 'life_event_type_id' => $meal->id, 'is_in_person' => null]);
        LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_id' => $jim->id, 'position' => 0]);

        $old = new LifeEventFormBlock(user: $user, vault: $vault, contact: $jim, lifeEvent: $lifeEvent)->projection()['meeting'];

        $this->assertSame('unspecified', $old['mode']);
        $this->assertSame('unspecified', $old['saved']);
        $this->assertTrue($old['editing']);
        $this->assertTrue($old['touched']);
    }

    private function block(User $user, Vault $vault, Contact $contact): LifeEventFormBlock
    {
        return new LifeEventFormBlock(user: $user, vault: $vault, contact: $contact);
    }
}
