<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Actions\CreateLifeEvent;
use App\Enums\FieldTypeEnum;
use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactLifeEventControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_records_a_life_event_and_says_whose_timeline_it_is_on(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $pam = $this->contactOn($vault, 'Pam');
        $move = $this->lifeEventTypeAsking($user, 'Move');

        $this->actingAs($user)
            ->post($this->url($vault, $jim), [
                'life_event_type_id' => $move->id,
                'happened_on' => '2026-07-03',
                'participants' => [$pam->id],
                'title' => 'Moved to a house near the office',
            ])
            ->assertRedirect(route('contacts.show', ['vault' => $vault, 'contact' => $jim]))
            ->assertSessionHas('status')
            ->assertSessionHas('lifeEventJustAdded', LifeEvent::query()->sole()->id);

        $this->assertDatabaseHas('life_events', ['title' => 'Moved to a house near the office', 'participant_count' => 2, 'user_was_there' => false]);
    }

    #[Test]
    public function it_records_that_the_user_was_there(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $lunch = $this->lifeEventTypeAsking($user, 'Lunch');

        $this->actingAs($user)
            ->post($this->url($vault, $jim), [
                'life_event_type_id' => $lunch->id,
                'happened_on' => '2026-07-03',
                'user_was_there' => '1',
            ])
            ->assertRedirect(route('contacts.show', ['vault' => $vault, 'contact' => $jim]));

        $this->assertDatabaseHas('life_events', ['life_event_type_id' => $lunch->id, 'user_was_there' => true]);
    }

    #[Test]
    public function it_takes_the_suggestion_of_the_type_unless_the_form_answers(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $dinner = $this->lifeEventTypeAsking($user, 'Dinner');
        $dinner->update(['is_in_person' => true]);
        $post = fn (array $extra, string $title) => $this->actingAs($user)->post($this->url($vault, $jim), [
            'life_event_type_id' => $dinner->id,
            'happened_on' => '2026-07-03',
            'user_was_there' => '1',
            'title' => $title,
            ...$extra,
        ]);

        $post([], 'Suggested')->assertSessionHasNoErrors();
        $post(['is_in_person' => 'no'], 'Remote')->assertSessionHasNoErrors();
        $post(['is_in_person' => 'unspecified'], 'Unsaid')->assertSessionHasNoErrors();

        $mode = fn (string $title): ?bool => LifeEvent::query()->where('title', $title)->sole()->is_in_person;

        $this->assertTrue($mode('Suggested'));
        $this->assertFalse($mode('Remote'));
        $this->assertNull($mode('Unsaid'));
    }

    #[Test]
    public function it_refuses_yes_when_the_user_was_not_there_with_somebody_else(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $dinner = $this->lifeEventTypeAsking($user, 'Dinner');

        $this->actingAs($user)
            ->post($this->url($vault, $jim), ['life_event_type_id' => $dinner->id, 'happened_on' => '2026-07-03', 'is_in_person' => 'yes'])
            ->assertSessionHasErrors('is_in_person');

        $this->assertDatabaseCount('life_events', 0);
    }

    #[Test]
    public function it_names_the_user_last_on_the_timeline_when_the_user_was_there(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $dwight = $this->contactOn($vault, 'Dwight');
        $pam = $this->contactOn($vault, 'Pam');

        foreach ([[$dwight, true], [$pam, false]] as [$participant, $userWasThere]) {
            new CreateLifeEvent(
                user: $user,
                vault: $vault,
                contact: $jim,
                lifeEventType: $this->lifeEventTypeAsking($user, 'Lunch'),
                happenedOn: CarbonImmutable::parse('2026-06-01'),
                participants: [$participant],
                userWasThere: $userWasThere,
            )->execute();
        }

        $this->actingAs($user)
            ->get(route('contacts.show', ['vault' => $vault, 'contact' => $jim]))
            ->assertOk()
            ->assertSeeText('With Dwight and you')
            ->assertSeeText('With Pam')
            ->assertDontSeeText('With Pam and you');
    }

    #[Test]
    public function it_refuses_a_life_event_with_no_date_or_a_duration_of_nothing(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $move = $this->lifeEventTypeAsking($user, 'Move');

        $this->actingAs($user)
            ->post($this->url($vault, $jim), [
                'life_event_type_id' => $move->id,
                'duration_in_minutes' => 0,
            ])
            ->assertSessionHasErrors(['happened_on', 'duration_in_minutes']);

        $this->assertSame(0, LifeEvent::query()->count());
    }

    #[Test]
    public function it_records_corrects_and_removes_a_period(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $payload = ['life_event_type_id' => $this->lifeEventTypeAsking($user, 'Trip')->id, 'happened_on' => '2026-07-03'];

        $this->actingAs($user)->post($this->url($vault, $jim), [...$payload, 'ended_on' => '2026-07-02'])->assertSessionHasErrors('ended_on');
        $this->actingAs($user)->post($this->url($vault, $jim), [...$payload, 'ended_on' => '2026-07-06'])->assertSessionHasNoErrors();

        $lifeEvent = LifeEvent::query()->sole();
        $address = ['vault' => $vault, 'contact' => $jim, 'lifeEvent' => $lifeEvent];
        $this->assertEquals('2026-07-06', $lifeEvent->ended_on?->toDateString());

        $this->actingAs($user)
            ->put(route('contacts.lifeEvents.update', $address), [...$payload, 'ended_on' => '2026-07-01'])
            ->assertRedirect(route('contacts.lifeEvents.edit', $address))
            ->assertSessionHasErrors('ended_on')
            ->assertSessionHasInput('ended_on', '2026-07-01');

        $this->actingAs($user)->put(route('contacts.lifeEvents.update', $address), [...$payload, 'ended_on' => '2026-07-05'])->assertSessionHasNoErrors();
        $this->assertEquals('2026-07-05', $lifeEvent->refresh()->ended_on?->toDateString());

        $this->actingAs($user)->put(route('contacts.lifeEvents.update', $address), [...$payload, 'ended_on' => ''])->assertSessionHasNoErrors();
        $this->assertNull($lifeEvent->refresh()->ended_on);
    }

    #[Test]
    public function it_refuses_a_value_its_custom_field_refuses(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $sale = $this->lifeEventTypeAsking($user, 'Sale', ['Reams' => FieldTypeEnum::Number]);
        $reams = $sale->structure->publishedVersion->inputFields()->firstOrFail();

        $this->actingAs($user)
            ->post($this->url($vault, $jim), [
                'life_event_type_id' => $sale->id,
                'happened_on' => '2026-07-03',
                'fields' => [$reams->id => 'a lot'],
            ])
            ->assertSessionHasErrors("fields.{$reams->id}");
    }

    #[Test]
    public function it_keeps_a_date_whose_year_is_unknown_and_one_written_in_another_calendar(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $wedding = $this->lifeEventTypeAsking($user, 'Wedding', ['Anniversary' => FieldTypeEnum::RecurringDate, 'Feast' => FieldTypeEnum::RecurringDate]);
        [$anniversary, $feast] = $wedding->structure->publishedVersion->inputFields()->values()->all();

        $this->actingAs($user)
            ->post($this->url($vault, $jim), [
                'life_event_type_id' => $wedding->id,
                'happened_on' => '2026-07-03',
                'fields' => [
                    $anniversary->id => '2024-06-12',
                    $feast->id => ['year' => '', 'month' => '9', 'is_leap_month' => '0', 'day' => '1'],
                ],
                'year_is_unknown' => [$anniversary->id => '1'],
                'calendars' => [$feast->id => 'islamic-civil'],
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('field_values', ['field_id' => $anniversary->id, 'year_is_unknown' => true]);
        $this->assertDatabaseHas('field_values', ['field_id' => $feast->id, 'calendar_system' => 'islamic-civil', 'calendar_month' => 9, 'calendar_day' => 1]);
    }

    #[Test]
    public function it_ignores_a_value_for_a_field_the_type_does_not_ask_for(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $call = $this->lifeEventTypeAsking($user, 'Call');
        $sale = $this->lifeEventTypeAsking($user, 'Sale', ['Client' => FieldTypeEnum::Text]);
        $client = $sale->structure->publishedVersion->inputFields()->firstOrFail();

        $this->actingAs($user)
            ->post($this->url($vault, $jim), [
                'life_event_type_id' => $call->id,
                'happened_on' => '2026-07-03',
                'fields' => [$client->id => 'Blue Cross'],
            ])
            ->assertRedirect();

        $this->assertDatabaseMissing('field_values', ['field_id' => $client->id]);
    }

    #[Test]
    public function it_says_so_when_the_type_can_no_longer_be_chosen(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $fax = $this->lifeEventTypeAsking($user, 'Fax');
        $fax->update(['is_active' => false]);

        $this->actingAs($user)
            ->post($this->url($vault, $jim), [
                'life_event_type_id' => $fax->id,
                'happened_on' => '2026-07-03',
            ])
            ->assertSessionHasErrors(['life_event_type_id']);
    }

    #[Test]
    public function it_says_so_when_the_user_says_they_missed_a_life_event_of_their_own(): void
    {
        [$user, $vault] = $this->jim();
        $michael = $this->contactOn($vault, 'Michael');
        $michael->update(['is_me' => true]);

        $this->actingAs($user)
            ->post($this->url($vault, $michael), [
                'life_event_type_id' => $this->lifeEventTypeAsking($user, 'Reflection')->id,
                'happened_on' => '2026-07-03',
            ])
            ->assertSessionHasErrors(['user_was_there' => 'This is the contact that represents you, so you were there.']);

        $this->assertSame(0, LifeEvent::query()->count());
    }

    #[Test]
    public function it_does_not_find_a_participant_kept_in_another_vault(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $karen = $this->contactOn(Vault::factory()->create(['account_id' => $user->account_id]), 'Karen');

        $this->actingAs($user)
            ->post($this->url($vault, $jim), [
                'life_event_type_id' => $this->lifeEventTypeAsking($user, 'Meeting')->id,
                'happened_on' => '2026-07-03',
                'participants' => [$karen->id],
            ])
            ->assertNotFound();
    }

    #[Test]
    public function it_opens_the_panel_to_record_a_life_event(): void
    {
        [$user, $vault, $jim] = $this->jim();

        $this->actingAs($user)
            ->get(route('contacts.lifeEvents.new', ['vault' => $vault, 'contact' => $jim]))
            ->assertOk()
            ->assertSee('aria-controls="life-event-panel"', escape: false);
    }

    #[Test]
    public function it_opens_the_panel_filled_in_to_correct_a_life_event(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $lifeEvent = $this->recorded($user, $vault, $jim, 'Call about the move');

        $this->actingAs($user)
            ->get(route('contacts.lifeEvents.edit', ['vault' => $vault, 'contact' => $jim, 'lifeEvent' => $lifeEvent]))
            ->assertOk()
            ->assertSee('value="Call about the move"', escape: false);
    }

    #[Test]
    public function it_saves_the_corrections_and_says_whose_timeline_it_is_on(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $lifeEvent = $this->recorded($user, $vault, $jim, 'Call');

        $this->actingAs($user)
            ->put(route('contacts.lifeEvents.update', ['vault' => $vault, 'contact' => $jim, 'lifeEvent' => $lifeEvent]), [
                'life_event_type_id' => $lifeEvent->life_event_type_id,
                'happened_on' => '2026-08-30',
                'title' => 'Call about the move',
            ])
            ->assertRedirect(route('contacts.show', ['vault' => $vault, 'contact' => $jim]))
            ->assertSessionHas('status')
            ->assertSessionHas('lifeEventEdited', $lifeEvent->id);

        $this->assertEquals('Call about the move', $lifeEvent->refresh()->title);
        $this->assertFalse($lifeEvent->user_was_there);
    }

    #[Test]
    public function it_refuses_a_correction_without_a_date_and_keeps_the_panel_editing(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $lifeEvent = $this->recorded($user, $vault, $jim, 'Call');

        $this->actingAs($user)
            ->from(route('contacts.show', ['vault' => $vault, 'contact' => $jim]))
            ->put(route('contacts.lifeEvents.update', ['vault' => $vault, 'contact' => $jim, 'lifeEvent' => $lifeEvent]), [
                'life_event_type_id' => $lifeEvent->life_event_type_id,
            ])
            ->assertRedirect(route('contacts.lifeEvents.edit', ['vault' => $vault, 'contact' => $jim, 'lifeEvent' => $lifeEvent]))
            ->assertSessionHasErrors('happened_on');
    }

    #[Test]
    public function it_does_not_find_a_life_event_the_contact_did_not_take_part_in(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $dwight = $this->contactOn($vault, 'Dwight');
        $lifeEvent = $this->recorded($user, $vault, $jim, 'Call');

        $this->actingAs($user)
            ->get(route('contacts.lifeEvents.edit', ['vault' => $vault, 'contact' => $dwight, 'lifeEvent' => $lifeEvent]))
            ->assertNotFound();

        $this->actingAs($user)
            ->delete(route('contacts.lifeEvents.destroy', ['vault' => $vault, 'contact' => $dwight, 'lifeEvent' => $lifeEvent]))
            ->assertNotFound();
    }

    #[Test]
    public function it_deletes_a_life_event_and_offers_to_take_it_back(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $lifeEvent = $this->recorded($user, $vault, $jim, 'Call');

        $this->actingAs($user)
            ->delete(route('contacts.lifeEvents.destroy', ['vault' => $vault, 'contact' => $jim, 'lifeEvent' => $lifeEvent]))
            ->assertRedirect(route('contacts.show', ['vault' => $vault, 'contact' => $jim]))
            ->assertSessionHas('status')
            ->assertSessionHas('lifeEventDeleted', $lifeEvent->uuid)
            ->assertSessionHas('lifeEventDeletedLine');

        $this->assertSoftDeleted($lifeEvent);

        $this->actingAs($user)
            ->withSession(['lifeEventDeleted' => $lifeEvent->uuid, 'lifeEventDeletedLine' => 'Call, 01/06/2026, is deleted from the timeline of Jim.'])
            ->get(route('contacts.show', ['vault' => $vault, 'contact' => $jim]))
            ->assertSee(route('contacts.lifeEventRestoration.update', ['vault' => $vault, 'contact' => $jim, 'lifeEventUuid' => $lifeEvent->uuid]), escape: false);
    }

    private function recorded(User $user, Vault $vault, Contact $contact, string $typeName): LifeEvent
    {
        return new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $contact,
            lifeEventType: $this->lifeEventTypeAsking($user, $typeName),
            happenedOn: CarbonImmutable::parse('2026-06-01'),
            title: $typeName === 'Call' ? null : $typeName,
        )->execute();
    }

    /** @return array{0: User, 1: Vault, 2: Contact} */
    private function jim(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return [$user, $vault, $this->contactOn($vault, 'Jim')];
    }

    private function contactOn(Vault $vault, string $firstName): Contact
    {
        return Contact::factory()->create([
            'account_id' => $vault->account_id,
            'vault_id' => $vault->id,
            'first_name' => $firstName,
        ]);
    }

    private function url(Vault $vault, Contact $contact): string
    {
        return route('contacts.lifeEvents.create', ['vault' => $vault, 'contact' => $contact]);
    }
}
