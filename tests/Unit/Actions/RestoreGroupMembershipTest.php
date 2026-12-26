<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\RestoreGroupMembership;
use App\Enums\UserActionEnum;
use App\Exceptions\CannotRestoreFromTheTrash;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RestoreGroupMembershipTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_brings_it_back_from_the_trash(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $group = Group::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $membership = GroupMember::factory()->create(['group_id' => $group->id, 'deleted_at' => now()]);

        new RestoreGroupMembership(user: $user, vault: $vault, membership: $membership)->execute();

        $this->assertNotSoftDeleted($membership);

        Queue::assertPushedOn('low', LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::GroupMembershipRestoration);
    }

    #[Test]
    public function it_refuses_a_record_of_another_vault(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $group = Group::factory()->create(['account_id' => $user->account_id]);
        $membership = GroupMember::factory()->create(['group_id' => $group->id, 'deleted_at' => now()]);

        $this->expectException(ModelNotFoundException::class);

        new RestoreGroupMembership(user: $user, vault: $vault, membership: $membership)->execute();
    }

    #[Test]
    public function it_refuses_somebody_who_joined_the_group_again_in_the_meantime(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $group = Group::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $michael = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael', 'last_name' => 'Scott']);
        GroupMember::factory()->create(['group_id' => $group->id, 'contact_id' => $michael->id]);
        $membership = GroupMember::factory()->create(['group_id' => $group->id, 'contact_id' => $michael->id, 'deleted_at' => now()]);

        try {
            new RestoreGroupMembership(user: $user, vault: $vault, membership: $membership)->execute();
            $this->fail('The membership was restored twice.');
        } catch (CannotRestoreFromTheTrash $e) {
            $this->assertSame('Michael Scott is already in this group.', $e->getMessage());
        }

        $this->assertSoftDeleted($membership);
    }
}
