<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Actions\CreateLifeEvent;
use App\Jobs\RecordLastInTouchOfTheDay;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RecordLastInTouchOfTheDayTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_records_a_life_event_once_its_day_has_come(): void
    {
        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2026-11-20'));

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'last_interaction_at' => null]);

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Meal'),
            happenedOn: CarbonImmutable::parse('2026-11-21'),
            userWasThere: true,
        )->execute();

        new RecordLastInTouchOfTheDay()->handle();

        $this->assertNull($jim->refresh()->last_interaction_at);

        $this->travelTo(CarbonImmutable::parse('2026-11-21 02:15'));

        new RecordLastInTouchOfTheDay()->handle();

        $this->assertEquals('2026-11-21', $jim->refresh()->last_interaction_at?->toDateString());
    }

    #[Test]
    public function it_leaves_a_life_event_the_user_was_not_there_for(): void
    {
        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2026-11-20'));

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'last_interaction_at' => null]);

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Meal'),
            happenedOn: CarbonImmutable::parse('2026-11-21'),
            userWasThere: false,
        )->execute();

        $this->travelTo(CarbonImmutable::parse('2026-11-21 02:15'));

        new RecordLastInTouchOfTheDay()->handle();

        $this->assertNull($jim->refresh()->last_interaction_at);
    }

    #[Test]
    public function it_follows_a_period_day_by_day_and_stops_on_its_last_day(): void
    {
        $jim = $this->tripWithJim();

        $days = [
            '2026-12-18' => null,
            '2026-12-19' => '2026-12-19',
            '2026-12-20' => '2026-12-20',
            '2026-12-21' => '2026-12-21',
            '2026-12-22' => '2026-12-22',
            '2026-12-23' => '2026-12-22',
            '2026-12-24' => '2026-12-22',
        ];

        foreach ($days as $today => $lastDay) {
            $this->travelTo(CarbonImmutable::parse("{$today} 02:15"));
            new RecordLastInTouchOfTheDay()->handle();

            $this->assertSame($lastDay, $jim->refresh()->last_interaction_at?->toDateString(), $today);
            $this->assertSame($lastDay, $jim->last_seen_to?->toDateString(), $today);
        }
    }

    #[Test]
    public function it_catches_up_on_a_period_that_ended_while_it_was_not_running(): void
    {
        $jim = $this->tripWithJim();

        $this->travelTo(CarbonImmutable::parse('2026-12-20 02:15'));
        new RecordLastInTouchOfTheDay()->handle();

        $this->travelTo(CarbonImmutable::parse('2026-12-27 02:15'));
        new RecordLastInTouchOfTheDay()->handle();

        $this->assertSame('2026-12-22', $jim->refresh()->last_interaction_at?->toDateString());
    }

    #[Test]
    public function it_works_out_every_period_when_it_remembers_no_run(): void
    {
        $jim = $this->tripWithJim();

        $this->travelTo(CarbonImmutable::parse('2026-12-27 02:15'));
        new RecordLastInTouchOfTheDay()->handle();

        $this->assertSame('2026-12-22', $jim->refresh()->last_interaction_at?->toDateString());
    }

    private function tripWithJim(): Contact
    {
        Queue::fake();
        Cache::flush();
        $this->travelTo(CarbonImmutable::parse('2026-12-17 12:00'));

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->me()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'last_interaction_at' => null]);

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $this->lifeEventTypeAsking($user, 'Trip'),
            happenedOn: CarbonImmutable::parse('2026-12-19'),
            userWasThere: true,
            inPerson: true,
            endedOn: CarbonImmutable::parse('2026-12-22'),
        )->execute();

        return $jim;
    }
}
