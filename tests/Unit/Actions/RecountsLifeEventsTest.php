<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\CreateLifeEvent;
use App\Actions\DestroyLifeEvent;
use App\Actions\MergeContacts;
use App\Actions\RestoreLifeEvent;
use App\Actions\UndoContactMerge;
use App\Actions\UpdateLifeEvent;
use App\Enums\DatePrecisionEnum;
use App\Jobs\RecordLastInTouchOfTheDay;
use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\LifeEventType;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RecountsLifeEventsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Vault $vault;

    private Contact $jim;

    private LifeEventType $meal;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        Cache::flush();
        $this->travelTo(CarbonImmutable::parse('2026-05-09 10:00'));

        $this->user = User::factory()->create();
        $this->vault = Vault::factory()->create(['account_id' => $this->user->account_id]);
        Contact::factory()->me()->create(['account_id' => $this->user->account_id, 'vault_id' => $this->vault->id]);
        $this->jim = Contact::factory()->create(['account_id' => $this->user->account_id, 'vault_id' => $this->vault->id, 'first_name' => 'Jim']);
        $this->meal = $this->lifeEventTypeAsking($this->user, 'Meal');
    }

    #[Test]
    public function it_shows_the_meeting_in_person_apart_from_the_call_that_came_after(): void
    {
        $dinner = $this->record('2026-05-04', inPerson: true);
        $call = $this->record('2026-05-08', inPerson: false);

        $jim = $this->jim->refresh();

        $this->assertEquals('2026-05-04', $jim->last_seen_from?->toDateString());
        $this->assertEquals('2026-05-04', $jim->last_seen_to?->toDateString());
        $this->assertSame($dinner->id, $jim->last_seen_life_event_id);
        $this->assertEquals('2026-05-08', $jim->last_interaction_at?->toDateString());
        $this->assertNotSame($call->id, $jim->last_seen_life_event_id);
    }

    #[Test]
    public function it_counts_a_meeting_the_user_was_at_whatever_its_type_suggests(): void
    {
        $this->meal->update(['updates_last_in_touch' => false]);

        $this->record('2026-05-06', inPerson: true);

        $jim = $this->jim->refresh();

        $this->assertEquals('2026-05-06', $jim->last_seen_to?->toDateString());
        $this->assertEquals('2026-05-06', $jim->last_interaction_at?->toDateString());
    }

    #[Test]
    public function it_ignores_what_is_remote_unspecified_or_was_told_about(): void
    {
        $this->record('2026-05-04', inPerson: false);
        $this->record('2026-05-05', inPerson: null);
        $this->record('2026-05-06', inPerson: null, userWasThere: false);

        $jim = $this->jim->refresh();

        $this->assertNull($jim->last_seen_from);
        $this->assertNull($jim->last_seen_life_event_id);
    }

    #[Test]
    public function it_never_shows_a_meeting_that_has_not_started(): void
    {
        $this->record('2026-05-10', inPerson: true);

        $this->assertNull($this->jim->refresh()->last_seen_life_event_id);
    }

    #[Test]
    public function it_follows_a_trip_to_its_latest_elapsed_day_and_stays_on_the_last_one(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-05-03 12:00'));
        $trip = $this->record('2026-05-04', inPerson: true, endedOn: '2026-05-07');
        $this->assertNull($this->jim->refresh()->last_seen_life_event_id);

        $this->travelTo(CarbonImmutable::parse('2026-05-06 02:15'));
        new RecordLastInTouchOfTheDay()->handle();
        $jim = $this->jim->refresh();
        $this->assertEquals('2026-05-06', $jim->last_seen_from?->toDateString());
        $this->assertEquals('2026-05-06', $jim->last_seen_to?->toDateString());
        $this->assertSame($trip->id, $jim->last_seen_life_event_id);

        $this->travelTo(CarbonImmutable::parse('2026-05-09 02:15'));
        new RecordLastInTouchOfTheDay()->handle();
        $jim = $this->jim->refresh();
        $this->assertEquals('2026-05-07', $jim->last_seen_from?->toDateString());
        $this->assertEquals('2026-05-07', $jim->last_seen_to?->toDateString());
    }

    #[Test]
    public function it_catches_up_on_the_days_a_missed_run_left_behind(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-05-03 12:00'));
        $this->record('2026-05-04', inPerson: true, endedOn: '2026-05-07');
        $this->travelTo(CarbonImmutable::parse('2026-05-05 02:15'));
        new RecordLastInTouchOfTheDay()->handle();

        $this->travelTo(CarbonImmutable::parse('2026-05-09 02:15'));
        new RecordLastInTouchOfTheDay()->handle();

        $this->assertEquals('2026-05-07', $this->jim->refresh()->last_seen_to?->toDateString());
    }

    #[Test]
    public function it_moves_last_in_touch_to_the_last_day_of_a_period_already_reached(): void
    {
        $this->record('2026-05-01', inPerson: null, endedOn: '2026-05-04');
        $this->assertEquals('2026-05-04', $this->jim->refresh()->last_interaction_at?->toDateString());
        $this->assertEquals('2026-05-01', $this->jim->last_life_event_at?->toDateString());

        $underWay = $this->record('2026-05-06', inPerson: null, endedOn: '2026-05-12');
        $this->assertEquals('2026-05-09', $this->jim->refresh()->last_interaction_at?->toDateString());

        $this->endOn($underWay, '2026-05-07');
        $this->assertEquals('2026-05-07', $this->jim->refresh()->last_interaction_at?->toDateString());

        $this->endOn($underWay, null);
        $this->assertEquals('2026-05-06', $this->jim->refresh()->last_interaction_at?->toDateString());
        $this->assertEquals('2026-05-06', $this->jim->last_life_event_at?->toDateString());
    }

    #[Test]
    public function it_takes_the_latest_day_among_a_period_and_a_single_day(): void
    {
        $trip = $this->record('2026-05-01', inPerson: null, endedOn: '2026-05-07');
        $this->record('2026-05-05', inPerson: null);
        $this->endOn($trip, '2026-05-06');

        $this->assertEquals('2026-05-06', $this->jim->refresh()->last_interaction_at?->toDateString());

        $this->endOn($trip, '2026-05-03');

        $this->assertEquals('2026-05-05', $this->jim->refresh()->last_interaction_at?->toDateString());
    }

    #[Test]
    public function it_leaves_last_in_touch_alone_for_a_period_ahead_or_not_attended(): void
    {
        $ahead = $this->record('2026-05-10', inPerson: null, endedOn: '2026-05-12');
        $told = $this->record('2026-05-01', inPerson: null, userWasThere: false, endedOn: '2026-05-04');
        $this->assertNull($this->jim->refresh()->last_interaction_at);

        $this->endOn($ahead, '2026-05-14');
        $this->assertNull($this->jim->refresh()->last_interaction_at);
        $this->assertInstanceOf(CarbonImmutable::class, $told->refresh()->ended_on);
    }

    #[Test]
    public function it_reads_only_the_start_of_a_period_less_precise_than_the_day(): void
    {
        $spring = $this->record('2026-03-01', inPerson: null, endedOn: '2026-05-01', precision: DatePrecisionEnum::Month);
        $this->assertEquals('2026-03-01', $this->jim->refresh()->last_interaction_at?->toDateString());

        $this->endOn($spring, '2026-05-01');
        $this->assertEquals('2026-03-01', $this->jim->refresh()->last_interaction_at?->toDateString());
    }

    #[Test]
    public function it_gives_a_month_its_whole_range_only_once_it_is_over(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-04-20 12:00'));
        $april = $this->record('2026-04-15', inPerson: true, precision: DatePrecisionEnum::Month);
        $this->assertNull($this->jim->refresh()->last_seen_life_event_id);

        $this->travelTo(CarbonImmutable::parse('2026-05-01 02:15'));
        new RecordLastInTouchOfTheDay()->handle();

        $jim = $this->jim->refresh();
        $this->assertEquals('2026-04-01', $jim->last_seen_from?->toDateString());
        $this->assertEquals('2026-04-30', $jim->last_seen_to?->toDateString());
        $this->assertSame($april->id, $jim->last_seen_life_event_id);
        $this->assertSame(DatePrecisionEnum::Month, $jim->lastSeenPrecision());
    }

    #[Test]
    public function it_keeps_an_overlapping_month_and_day_as_one_uncertain_range(): void
    {
        $this->record('2026-04-01', inPerson: true, precision: DatePrecisionEnum::Month);
        $twentieth = $this->record('2026-04-20', inPerson: true);

        $jim = $this->jim->refresh();

        $this->assertEquals('2026-04-20', $jim->last_seen_from?->toDateString());
        $this->assertEquals('2026-04-30', $jim->last_seen_to?->toDateString());
        $this->assertSame($twentieth->id, $jim->last_seen_life_event_id);
        $this->assertSame(DatePrecisionEnum::Month, $jim->lastSeenPrecision());
    }

    #[Test]
    public function it_keeps_an_undated_meeting_as_the_source_when_no_dated_one_qualifies(): void
    {
        $unknown = $this->record('2026-01-01', inPerson: true, precision: DatePrecisionEnum::Unknown);

        $jim = $this->jim->refresh();

        $this->assertNull($jim->last_seen_from);
        $this->assertNull($jim->last_seen_to);
        $this->assertSame($unknown->id, $jim->last_seen_life_event_id);

        $dated = $this->record('2026-05-02', inPerson: true);

        $this->assertSame($dated->id, $jim->refresh()->last_seen_life_event_id);
    }

    #[Test]
    public function it_falls_back_to_the_previous_meeting_on_deletion_and_returns_on_restoration(): void
    {
        $earlier = $this->record('2026-05-01', inPerson: true);
        $later = $this->record('2026-05-05', inPerson: true);

        new DestroyLifeEvent(user: $this->user, vault: $this->vault, contact: $this->jim, lifeEvent: $later)->execute();

        $this->assertSame($earlier->id, $this->jim->refresh()->last_seen_life_event_id);

        new RestoreLifeEvent(user: $this->user, vault: $this->vault, contact: $this->jim, lifeEvent: $later->refresh())->execute();

        $this->assertSame($later->id, $this->jim->refresh()->last_seen_life_event_id);
    }

    #[Test]
    public function it_hands_the_meetings_to_the_contact_that_absorbs_another_and_takes_them_back_on_undo(): void
    {
        $james = Contact::factory()->create(['account_id' => $this->user->account_id, 'vault_id' => $this->vault->id, 'first_name' => 'James']);
        $meeting = new CreateLifeEvent(
            user: $this->user,
            vault: $this->vault,
            contact: $james,
            lifeEventType: $this->meal,
            happenedOn: CarbonImmutable::parse('2026-05-05'),
            userWasThere: true,
            inPerson: true,
        )->execute();

        $merge = new MergeContacts(user: $this->user, kept: $this->jim, absorbed: $james)->execute();

        $this->assertSame($meeting->id, $this->jim->refresh()->last_seen_life_event_id);

        new UndoContactMerge(user: $this->user, merge: $merge)->execute();

        $this->assertNull($this->jim->refresh()->last_seen_life_event_id);
        $this->assertSame($meeting->id, $james->refresh()->last_seen_life_event_id);
    }

    #[Test]
    public function it_never_gives_the_user_own_contact_a_last_seen(): void
    {
        $this->record('2026-05-05', inPerson: true);

        $me = Contact::query()->where('vault_id', $this->vault->id)->where('is_me', true)->sole();

        $this->assertNull($me->last_seen_life_event_id);
    }

    private function endOn(LifeEvent $lifeEvent, ?string $day): void
    {
        new UpdateLifeEvent(
            user: $this->user,
            vault: $this->vault,
            contact: $this->jim,
            lifeEvent: $lifeEvent,
            lifeEventType: $this->meal,
            happenedOn: $lifeEvent->happened_on,
            userWasThere: $lifeEvent->user_was_there,
            changesEndedOn: true,
            endedOn: $day === null ? null : CarbonImmutable::parse($day),
        )->execute();
    }

    private function record(string $on, ?bool $inPerson, bool $userWasThere = true, ?string $endedOn = null, DatePrecisionEnum $precision = DatePrecisionEnum::Day): LifeEvent
    {
        return new CreateLifeEvent(
            user: $this->user,
            vault: $this->vault,
            contact: $this->jim,
            lifeEventType: $this->meal,
            happenedOn: CarbonImmutable::parse($on),
            userWasThere: $userWasThere,
            datePrecision: $precision,
            inPerson: $inPerson,
            endedOn: $endedOn === null ? null : CarbonImmutable::parse($endedOn),
        )->execute();
    }
}
