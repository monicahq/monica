<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Jobs\RecountLifeEventsOfContacts;
use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RecountLifeEventsOfContactsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_works_out_the_counts_of_the_contacts_it_is_given_from_the_records(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-07'));

        $vault = Vault::factory()->create();
        $jim = Contact::factory()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, 'life_event_count' => 0, 'last_life_event_at' => null, 'last_interaction_at' => null]);
        $lifeEvent = LifeEvent::factory()->create(['vault_id' => $vault->id, 'happened_on' => '2026-12-01', 'user_was_there' => true]);
        $lifeEvent->lifeEventType->update(['updates_last_in_touch' => true]);
        LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_id' => $jim->id]);

        new RecountLifeEventsOfContacts(contactIds: [$jim->id])->handle();

        $jim->refresh();
        $this->assertEquals(1, $jim->life_event_count);
        $this->assertEquals('2026-12-01', $jim->last_life_event_at?->toDateString());
        $this->assertEquals('2026-12-01', $jim->last_interaction_at?->toDateString());
    }
}
