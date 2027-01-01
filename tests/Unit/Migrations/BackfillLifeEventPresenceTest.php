<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Migrations;

use App\Enums\LifeEventSourceEnum;
use App\Jobs\RecountLifeEventsOfContacts;
use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\Vault;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class BackfillLifeEventPresenceTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_leaves_a_life_event_recorded_before_presence_shipped_alone(): void
    {
        Queue::fake();

        [$vault, $michael, $jim] = $this->office();
        $lifeEvent = $this->lifeEventOn($vault, [$jim], userWasThere: true, createdAt: '2026-11-20 10:00:00');

        $this->migration()->up();

        $this->assertTrue($lifeEvent->refresh()->user_was_there);
        $this->assertDatabaseMissing('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $michael->id]);
        Queue::assertNothingPushed();
    }

    #[Test]
    public function it_adds_the_users_own_contact_to_a_life_event_they_said_they_were_at(): void
    {
        Queue::fake();

        [$vault, $michael, $jim] = $this->office();
        $lifeEvent = $this->lifeEventOn($vault, [$jim], userWasThere: true);

        $this->migration()->up();

        $this->assertDatabaseHas('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $michael->id, 'position' => 1]);
        $this->assertDatabaseHas('life_events', ['id' => $lifeEvent->id, 'participant_count' => 2]);
    }

    #[Test]
    public function it_takes_the_users_own_contact_off_a_life_event_they_said_they_missed(): void
    {
        Queue::fake();

        [$vault, $michael, $jim] = $this->office();
        $lifeEvent = $this->lifeEventOn($vault, [$jim, $michael], userWasThere: false);

        $this->migration()->up();

        $this->assertDatabaseMissing('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $michael->id]);
        $this->assertDatabaseHas('life_events', ['id' => $lifeEvent->id, 'participant_count' => 1, 'user_was_there' => false]);
    }

    #[Test]
    public function it_marks_a_life_event_about_the_user_as_attended(): void
    {
        Queue::fake();

        [$vault, $michael, $jim] = $this->office();
        $lifeEvent = $this->lifeEventOn($vault, [$michael, $jim], userWasThere: false);

        $this->migration()->up();

        $this->assertTrue($lifeEvent->refresh()->user_was_there);
        $this->assertDatabaseHas('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $michael->id, 'position' => 0]);
    }

    #[Test]
    public function it_follows_the_people_ticked_on_a_life_event_recorded_on_a_group(): void
    {
        Queue::fake();

        [$vault, $michael, $jim] = $this->office();
        $lifeEvent = $this->lifeEventOn($vault, [$jim], userWasThere: true, createdFrom: LifeEventSourceEnum::Group);

        $this->migration()->up();

        $this->assertFalse($lifeEvent->refresh()->user_was_there);
        $this->assertDatabaseMissing('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $michael->id]);
    }

    #[Test]
    public function it_aligns_a_life_event_in_the_trash_too(): void
    {
        Queue::fake();

        [$vault, $michael, $jim] = $this->office();
        $lifeEvent = $this->lifeEventOn($vault, [$jim], userWasThere: true);
        $lifeEvent->delete();

        $this->migration()->up();

        $this->assertDatabaseHas('life_event_participants', ['life_event_id' => $lifeEvent->id, 'participant_id' => $michael->id]);
    }

    #[Test]
    public function it_recounts_everybody_on_a_life_event_it_changed_later_on_the_low_queue(): void
    {
        Queue::fake();

        [$vault, $michael, $jim] = $this->office();
        $this->lifeEventOn($vault, [$jim], userWasThere: true);

        $this->migration()->up();

        Queue::assertPushedOn('low', RecountLifeEventsOfContacts::class, function (RecountLifeEventsOfContacts $job) use ($michael, $jim): bool {
            $contactIds = $job->contactIds;
            sort($contactIds);

            return $contactIds === [$michael->id, $jim->id] && $job->delay !== null;
        });
    }

    /** @return array{0: Vault, 1: Contact, 2: Contact} */
    private function office(): array
    {
        $vault = Vault::factory()->create();
        $michael = Contact::factory()->me()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael']);
        $jim = Contact::factory()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, 'first_name' => 'Jim']);

        return [$vault, $michael, $jim];
    }

    /** @param  list<Contact>  $people */
    private function lifeEventOn(Vault $vault, array $people, bool $userWasThere, string $createdAt = '2026-12-01 10:00:00', LifeEventSourceEnum $createdFrom = LifeEventSourceEnum::Contact): LifeEvent
    {
        $lifeEvent = LifeEvent::factory()->create([
            'vault_id' => $vault->id,
            'user_was_there' => $userWasThere,
            'created_from' => $createdFrom,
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
        return require database_path('migrations/2026_12_07_000001_backfill_life_event_presence.php');
    }
}
