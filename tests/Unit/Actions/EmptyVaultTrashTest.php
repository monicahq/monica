<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\EmptyVaultTrash;
use App\Enums\UserActionEnum;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Group;
use App\Models\GroupNote;
use App\Models\LifeEvent;
use App\Models\LifeEventParticipant;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class EmptyVaultTrashTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_deletes_everything_in_the_trash_of_the_vault_for_good(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $otherVault = Vault::factory()->create(['account_id' => $user->account_id]);
        $toby = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'deleted_at' => now()]);
        $note = GroupNote::factory()->create(['group_id' => Group::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id])->id, 'deleted_at' => now()]);
        $elsewhere = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $otherVault->id, 'deleted_at' => now()]);

        new EmptyVaultTrash(user: $user, vault: $vault)->execute();

        $this->assertModelMissing($toby);
        $this->assertModelMissing($note);
        $this->assertSoftDeleted($elsewhere);

        Queue::assertPushedOn('low', LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::TrashEmptied);
        Queue::assertNotPushed(LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::TrashItemDestruction);
    }

    #[Test]
    public function it_carries_on_past_an_item_that_went_with_one_deleted_before_it(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jan = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'deleted_at' => now()->subDays(2)]);
        $lifeEvent = LifeEvent::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        LifeEventParticipant::factory()->create(['life_event_id' => $lifeEvent->id, 'participant_id' => $jan->id]);
        $lifeEvent->delete();
        $toby = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'deleted_at' => now()]);

        new EmptyVaultTrash(user: $user, vault: $vault)->execute();

        $this->assertModelMissing($jan);
        $this->assertModelMissing($lifeEvent);
        $this->assertModelMissing($toby);
    }
}
