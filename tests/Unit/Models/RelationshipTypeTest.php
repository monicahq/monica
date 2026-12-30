<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Models;

use App\Enums\RelationshipTypeEnum;
use App\Models\Account;
use App\Models\ContactMerge;
use App\Models\Relationship;
use App\Models\RelationshipType;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RelationshipTypeTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function a_supplied_type_reads_the_wording_the_product_gave_it(): void
    {
        $type = RelationshipType::factory()->system(RelationshipTypeEnum::ParentChild)->create();

        $this->assertFalse($type->is_symmetric);
    }

    #[Test]
    public function the_words_the_user_wrote_win_over_the_supplied_wording(): void
    {
        $type = RelationshipType::factory()->system(RelationshipTypeEnum::Friend)->create([
            'name' => 'Best friend',
            'role_a' => 'Best friend',
            'role_b' => 'Best friend',
        ]);

        $this->assertEquals('Best friend', $type->name);
        $this->assertEquals('Best friend', $type->role_a);
        $this->assertEquals('Best friend', $type->role_b);
    }

    #[Test]
    public function it_counts_the_relationships_written_with_it(): void
    {
        $type = RelationshipType::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $type->account_id]);

        Relationship::factory()->count(2)->create([
            'account_id' => $type->account_id,
            'vault_id' => $vault->id,
            'relationship_type_id' => $type->id,
        ]);

        $this->assertEquals(2, $type->relationshipCount());
    }

    #[Test]
    public function a_relationship_that_was_deleted_no_longer_uses_the_type(): void
    {
        $type = RelationshipType::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $type->account_id]);
        $relationship = Relationship::factory()->create([
            'account_id' => $type->account_id,
            'vault_id' => $vault->id,
            'relationship_type_id' => $type->id,
        ]);

        $relationship->delete();

        $this->assertEquals(0, $type->relationshipCount());
    }

    #[Test]
    public function only_the_offered_types_are_left_for_the_picker(): void
    {
        $account = Account::factory()->create();
        $offered = RelationshipType::factory()->create(['account_id' => $account->id, 'name' => 'Friend']);
        RelationshipType::factory()->inactive()->create(['account_id' => $account->id, 'name' => 'Fiancé']);

        $picked = RelationshipType::query()->where('account_id', $account->id)->active()->get();

        $this->assertCount(1, $picked);
        $this->assertTrue($offered->is($picked->first()));
    }

    #[Test]
    public function a_relationship_in_the_trash_keeps_the_type_in_use_unless_a_merge_dropped_it(): void
    {
        $type = RelationshipType::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $type->account_id]);
        $relationship = Relationship::factory()->create([
            'account_id' => $type->account_id,
            'vault_id' => $vault->id,
            'relationship_type_id' => $type->id,
            'deleted_at' => now(),
        ]);

        $this->assertTrue($type->isInUse());

        $relationship->forceFill(['deleted_with_type' => ContactMerge::class, 'deleted_with_id' => 1])->save();

        $this->assertFalse($type->isInUse());
    }
}
