<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Models\Contact;
use App\Models\LifeEvent;
use App\Models\LifeEventCategory;
use App\Models\LifeEventParticipant;
use App\Models\LifeEventType;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class LifeEventCriterionTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    #[Test]
    public function it_matches_type_category_and_period_on_the_same_event(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $celebrations = LifeEventCategory::factory()->create(['account_id' => $user->account_id, 'name' => 'Celebrations']);
        $wedding = LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $celebrations->id, 'name' => 'Wedding']);
        $move = LifeEventType::factory()->create(['account_id' => $user->account_id, 'name' => 'Moved']);
        $this->tookPart($this->contact($vault, 'Pam'), $wedding, '2009-10-10');
        $this->tookPart($this->contact($vault, 'Ryan'), $move, '2010-03-01');
        $this->contact($vault, 'Toby');

        $this->assertSame(['Pam'], $this->matching($user, $vault, 'has', ['type' => $wedding->uuid]));
        $this->assertSame(['Pam'], $this->matching($user, $vault, 'has', ['category' => $celebrations->uuid]));
        $this->assertSame(['Ryan'], $this->matching($user, $vault, 'has', ['from' => '2010-01-01', 'to' => '2010-12-31']));
        $this->assertSame([], $this->matching($user, $vault, 'has', ['type' => $wedding->uuid, 'from' => '2010-01-01']));
        $this->assertSame(['Toby'], $this->matching($user, $vault, 'does_not_have', []));
    }

    private function tookPart(Contact $contact, LifeEventType $type, string $day): void
    {
        $event = LifeEvent::factory()->create(['vault_id' => $contact->vault_id, 'life_event_type_id' => $type->id, 'happened_on' => $day]);
        LifeEventParticipant::factory()->create(['life_event_id' => $event->id, 'participant_id' => $contact->id]);
    }

    /**
     * @param  array<string, string>  $parameters
     * @return list<string>
     */
    private function matching(User $user, Vault $vault, string $operator, array $parameters): array
    {
        return $this->namesMatching($user, $vault, ['match' => 'all', 'conditions' => [['criterion' => 'life_event', 'operator' => $operator, 'parameters' => $parameters]]]);
    }

    private function contact(Vault $vault, string $firstName): Contact
    {
        return Contact::factory()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, 'first_name' => $firstName]);
    }
}
