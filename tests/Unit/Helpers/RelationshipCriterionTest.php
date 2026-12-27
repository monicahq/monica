<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Enums\RelationshipStatusEnum;
use App\Models\Contact;
use App\Models\Relationship;
use App\Models\RelationshipType;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class RelationshipCriterionTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    #[Test]
    public function it_matches_type_person_and_status_on_the_same_relationship(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $colleague = RelationshipType::factory()->create(['account_id' => $user->account_id, 'name' => 'Colleague']);
        $jim = $this->contact($vault, 'Jim');
        $pam = $this->contact($vault, 'Pam');
        $karen = $this->contact($vault, 'Karen');
        $this->contact($vault, 'Toby');
        $this->relate($colleague, $jim, $pam, RelationshipStatusEnum::Current);
        $this->relate($colleague, $karen, $jim, RelationshipStatusEnum::Ended);

        $this->assertSame(['Jim', 'Pam'], $this->matching($user, $vault, 'has', ['type' => $colleague->uuid, 'status' => 'current']));
        $this->assertSame(['Karen', 'Pam'], $this->matching($user, $vault, 'has', ['contact' => $jim->uuid]));
        $this->assertSame(['Karen'], $this->matching($user, $vault, 'has', ['contact' => $jim->uuid, 'status' => 'ended']));
        $this->assertSame(['Toby'], $this->matching($user, $vault, 'does_not_have', []));
    }

    #[Test]
    public function it_reads_the_side_of_a_relationship_that_is_not_symmetric(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $parent = RelationshipType::factory()->create(['account_id' => $user->account_id, 'name' => 'Parent', 'is_symmetric' => false]);
        $this->relate($parent, $this->contact($vault, 'Jim'), $this->contact($vault, 'Cece'), RelationshipStatusEnum::Current);

        $this->assertSame(['Jim'], $this->matching($user, $vault, 'has', ['type' => $parent->uuid, 'role' => 'a']));
        $this->assertSame(['Cece', 'Jim'], $this->matching($user, $vault, 'has', ['type' => '', 'role' => 'a']));
        $this->assertSame(['Cece'], $this->matching($user, $vault, 'has', ['type' => $parent->uuid, 'role' => 'b']));
    }

    #[Test]
    public function it_leaves_out_a_relationship_whose_other_side_is_in_the_trash(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $colleague = RelationshipType::factory()->create(['account_id' => $user->account_id, 'name' => 'Colleague']);
        $jim = $this->contact($vault, 'Jim');
        $pam = $this->contact($vault, 'Pam');
        $karen = $this->contact($vault, 'Karen');
        $this->relate($colleague, $jim, $karen, RelationshipStatusEnum::Current);
        $this->relate($colleague, $karen, $pam, RelationshipStatusEnum::Current);
        $karen->delete();

        $this->assertSame([], $this->matching($user, $vault, 'has', []));
        $this->assertSame(['Jim', 'Pam'], $this->matching($user, $vault, 'does_not_have', []));

        $karen->restore();

        $this->assertSame(['Jim', 'Karen', 'Pam'], $this->matching($user, $vault, 'has', []));
    }

    private function relate(RelationshipType $type, Contact $a, Contact $b, RelationshipStatusEnum $status): Relationship
    {
        return Relationship::factory()->create([
            'vault_id' => $a->vault_id,
            'relationship_type_id' => $type->id,
            'contact_a_id' => $a->id,
            'contact_b_id' => $b->id,
            'status' => $status,
        ]);
    }

    /**
     * @param  array<string, string>  $parameters
     * @return list<string>
     */
    private function matching(User $user, Vault $vault, string $operator, array $parameters): array
    {
        return $this->namesMatching($user, $vault, ['match' => 'all', 'conditions' => [['criterion' => 'relationship', 'operator' => $operator, 'parameters' => $parameters]]]);
    }

    private function contact(Vault $vault, string $firstName): Contact
    {
        return Contact::factory()->create(['account_id' => $vault->account_id, 'vault_id' => $vault->id, 'first_name' => $firstName]);
    }

    /** @return array{0: User, 1: Vault} */
    private function vaultOfSomebody(): array
    {
        $user = User::factory()->create();

        return [$user, Vault::factory()->create(['account_id' => $user->account_id])];
    }
}
