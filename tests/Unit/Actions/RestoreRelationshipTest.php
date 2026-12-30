<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Actions;

use App\Actions\RestoreRelationship;
use App\Enums\RelationshipStatusEnum;
use App\Enums\RelationshipTypeEnum;
use App\Enums\UserActionEnum;
use App\Exceptions\CannotRestoreFromTheTrash;
use App\Jobs\LogUserAction;
use App\Models\Contact;
use App\Models\Group;
use App\Models\Relationship;
use App\Models\RelationshipType;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RestoreRelationshipTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_brings_it_back_from_the_trash(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $group = Group::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id]);
        $relationship = Relationship::factory()->create(['account_id' => $user->account_id, 'vault_id' => $group->vault_id, 'deleted_at' => now()]);

        new RestoreRelationship(user: $user, vault: $vault, relationship: $relationship)->execute();

        $this->assertNotSoftDeleted($relationship);

        Queue::assertPushedOn('low', LogUserAction::class, fn (LogUserAction $job): bool => $job->action === UserActionEnum::RelationshipRestoration);
    }

    #[Test]
    public function it_refuses_a_record_of_another_vault(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $group = Group::factory()->create(['account_id' => $user->account_id]);
        $relationship = Relationship::factory()->create(['account_id' => $user->account_id, 'vault_id' => $group->vault_id, 'deleted_at' => now()]);

        $this->expectException(ModelNotFoundException::class);

        new RestoreRelationship(user: $user, vault: $vault, relationship: $relationship)->execute();
    }

    #[Test]
    public function it_refuses_a_link_recorded_again_in_the_meantime(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Jim', 'last_name' => 'Halpert']);
        $pam = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Pam', 'last_name' => 'Beesly']);
        $type = RelationshipType::factory()->create(['account_id' => $user->account_id]);
        $attributes = [
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'relationship_type_id' => $type->id,
            'contact_a_id' => $jim->id,
            'contact_b_id' => $pam->id,
            'status' => RelationshipStatusEnum::Current,
        ];
        Relationship::factory()->create($attributes);
        $trashed = Relationship::factory()->create([...$attributes, 'deleted_at' => now()]);

        try {
            new RestoreRelationship(user: $user, vault: $vault, relationship: $trashed)->execute();
            $this->fail('The duplicate link was restored.');
        } catch (CannotRestoreFromTheTrash $e) {
            $this->assertSame('These two people are already linked this way.', $e->getMessage());
        }

        $this->assertSoftDeleted($trashed);
    }

    #[Test]
    public function it_refuses_a_parentage_link_that_would_close_a_loop(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $alice = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Alice', 'last_name' => 'North']);
        $bob = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Bob', 'last_name' => 'South']);
        $type = RelationshipType::factory()->system(RelationshipTypeEnum::ParentChild)->create(['account_id' => $user->account_id]);
        $attributes = [
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'relationship_type_id' => $type->id,
            'status' => RelationshipStatusEnum::Current,
        ];
        // Bob is Alice's parent now; the trashed link made Alice Bob's parent.
        Relationship::factory()->create([...$attributes, 'contact_a_id' => $bob->id, 'contact_b_id' => $alice->id]);
        $trashed = Relationship::factory()->create([...$attributes, 'contact_a_id' => $alice->id, 'contact_b_id' => $bob->id, 'deleted_at' => now()]);

        try {
            new RestoreRelationship(user: $user, vault: $vault, relationship: $trashed)->execute();
            $this->fail('The parentage loop was restored.');
        } catch (CannotRestoreFromTheTrash $e) {
            $this->assertSame('That would make somebody their own ancestor.', $e->getMessage());
        }

        $this->assertSoftDeleted($trashed);
    }

    #[Test]
    public function it_refuses_an_ended_parentage_link_that_would_close_a_loop(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $michael = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael', 'last_name' => 'Scott']);
        $dwight = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Dwight', 'last_name' => 'Schrute']);
        $type = RelationshipType::factory()->system(RelationshipTypeEnum::ParentChild)->create(['account_id' => $user->account_id]);
        $attributes = [
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'relationship_type_id' => $type->id,
        ];
        Relationship::factory()->create([...$attributes, 'contact_a_id' => $dwight->id, 'contact_b_id' => $michael->id, 'status' => RelationshipStatusEnum::Current]);
        $ended = Relationship::factory()->create([...$attributes, 'contact_a_id' => $michael->id, 'contact_b_id' => $dwight->id, 'status' => RelationshipStatusEnum::Ended, 'deleted_at' => now()]);

        try {
            new RestoreRelationship(user: $user, vault: $vault, relationship: $ended)->execute();
            $this->fail('The parentage loop was restored.');
        } catch (CannotRestoreFromTheTrash $e) {
            $this->assertSame('That would make somebody their own ancestor.', $e->getMessage());
        }

        $this->assertSoftDeleted($ended);
    }

    #[Test]
    public function it_restores_an_ended_link_beside_a_current_one(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Jim', 'last_name' => 'Halpert']);
        $karen = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Karen', 'last_name' => 'Filippelli']);
        $type = RelationshipType::factory()->create(['account_id' => $user->account_id]);
        $attributes = [
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'relationship_type_id' => $type->id,
            'contact_a_id' => $jim->id,
            'contact_b_id' => $karen->id,
        ];
        Relationship::factory()->create([...$attributes, 'status' => RelationshipStatusEnum::Current]);
        $ended = Relationship::factory()->create([...$attributes, 'status' => RelationshipStatusEnum::Ended, 'deleted_at' => now()]);

        new RestoreRelationship(user: $user, vault: $vault, relationship: $ended)->execute();

        $this->assertNotSoftDeleted($ended);
    }
}
