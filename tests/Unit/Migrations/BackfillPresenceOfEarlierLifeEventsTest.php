<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Migrations;

use App\Jobs\RecountLifeEventsOfContacts;
use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\LifeEventType;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class BackfillPresenceOfEarlierLifeEventsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_says_the_user_missed_an_earlier_life_event_of_a_type_that_did_not_count(): void
    {
        Queue::fake();

        [$vault, $michael, $jim] = $this->office();
        $marriage = $this->typeIn($vault, updatesLastInTouch: false);
        $lifeEvent = $this->lifeEventOn($vault, $marriage, [$jim], createdAt: '2026-11-20 10:00:00');

        $this->migration()->up();

        $this->assertFalse($lifeEvent->refresh()->user_was_there);
        Queue::assertNothingPushed();
    }

    #[Test]
    public function it_keeps_an_earlier_life_event_that_lists_the_user_or_whose_type_counted(): void
    {
        Queue::fake();

        [$vault, $michael, $jim] = $this->office();
        $marriage = $this->typeIn($vault, updatesLastInTouch: false);
        $meal = $this->typeIn($vault, updatesLastInTouch: true);
        $attended = $this->lifeEventOn($vault, $marriage, [$jim, $michael], createdAt: '2026-11-20 10:00:00');
        $dinner = $this->lifeEventOn($vault, $meal, [$jim], createdAt: '2026-11-20 10:00:00');

        $this->migration()->up();

        $this->assertTrue($attended->refresh()->user_was_there);
        $this->assertTrue($dinner->refresh()->user_was_there);
    }

    #[Test]
    public function it_keeps_an_answer_given_once_the_switch_existed(): void
    {
        Queue::fake();

        [$vault, $michael, $jim] = $this->office();
        $marriage = $this->typeIn($vault, updatesLastInTouch: false);
        $lifeEvent = $this->lifeEventOn($vault, $marriage, [$jim], createdAt: '2026-12-01 10:00:00');

        $this->migration()->up();

        $this->assertTrue($lifeEvent->refresh()->user_was_there);
    }

    #[Test]
    public function it_recounts_the_people_of_the_life_events_that_now_count_on_the_low_queue(): void
    {
        Queue::fake();

        [$vault, $michael, $jim] = $this->office();
        $pam = Contact::factory()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, 'first_name' => 'Pam']);
        $marriage = $this->typeIn($vault, updatesLastInTouch: false);
        $this->lifeEventOn($vault, $marriage, [$jim, $michael], createdAt: '2026-12-01 10:00:00');
        $this->lifeEventOn($vault, $marriage, [$pam], createdAt: '2026-11-20 10:00:00');

        $this->migration()->up();

        Queue::assertPushedOn('low', RecountLifeEventsOfContacts::class, function (RecountLifeEventsOfContacts $job) use ($michael, $jim): bool {
            $contactIds = $job->contactIds;
            sort($contactIds);

            return $contactIds === [$michael->id, $jim->id] && $job->delay !== null;
        });
    }

    #[Test]
    public function it_stops_an_earlier_life_event_the_user_was_not_listed_at_from_moving_last_in_touch(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-17'));

        [$vault, $michael, $jim] = $this->office();
        $move = $this->typeIn($vault, updatesLastInTouch: false);
        $this->lifeEventOn($vault, $move, [$jim], createdAt: '2026-11-20 10:00:00', happenedOn: '2026-11-01');

        $this->migration()->up();
        new RecountLifeEventsOfContacts(contactIds: [$jim->id])->handle();

        $this->assertNull($jim->refresh()->last_interaction_at);
    }

    /** @return array{0: Vault, 1: Contact, 2: Contact} */
    private function office(): array
    {
        $vault = Vault::factory()->create();
        $michael = Contact::factory()->me()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael']);
        $jim = Contact::factory()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, 'first_name' => 'Jim']);

        return [$vault, $michael, $jim];
    }

    private function typeIn(Vault $vault, bool $updatesLastInTouch): LifeEventType
    {
        return LifeEventType::factory()->create(['account_id' => $vault->account_id, 'updates_last_in_touch' => $updatesLastInTouch]);
    }

    /** @param  list<Contact>  $people */
    private function lifeEventOn(Vault $vault, LifeEventType $type, array $people, string $createdAt, string $happenedOn = '2026-11-01'): LifeEvent
    {
        $lifeEvent = LifeEvent::factory()->create([
            'account_id' => $vault->account_id,
            'vault_id' => $vault->id,
            'life_event_type_id' => $type->id,
            'user_was_there' => true,
            'happened_on' => $happenedOn,
            'participant_count' => count($people),
            'created_at' => $createdAt,
        ]);

        foreach ($people as $position => $person) {
            LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_id' => $person->id, 'position' => $position]);
        }

        return $lifeEvent;
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2026_12_17_000000_backfill_presence_of_earlier_life_events.php');
    }
}
