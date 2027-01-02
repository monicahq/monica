<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Jobs;

use App\Actions\CreateLifeEvent;
use App\Jobs\RecountLastInTouchOfType;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RecountLastInTouchOfTypeTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_works_last_in_touch_out_again_for_the_people_of_the_type(): void
    {
        Queue::fake();
        $this->travelTo(CarbonImmutable::parse('2026-11-20'));

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $move = $this->lifeEventTypeAsking($user, 'Move');

        new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $move,
            happenedOn: CarbonImmutable::parse('2026-11-12'),
            userWasThere: true,
        )->execute();

        Contact::query()->whereKey($jim->id)->update(['last_interaction_at' => null]);

        new RecountLastInTouchOfType(lifeEventType: $move)->handle();

        $this->assertEquals('2026-11-12', $jim->refresh()->last_interaction_at?->toDateString());
    }
}
