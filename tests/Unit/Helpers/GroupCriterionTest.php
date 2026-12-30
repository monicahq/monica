<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\FilterDefinition;
use App\Helpers\FilterScope;
use App\Models\Contact;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Helpers\BuildsVersionedTemplates;
use Tests\TestCase;

final class GroupCriterionTest extends TestCase
{
    use BuildsVersionedTemplates;
    use RefreshDatabase;

    #[Test]
    public function it_reads_membership_of_any_all_and_none_of_the_named_groups(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $committee = Group::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'name' => 'Party planning committee']);
        $club = Group::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'name' => 'Finer things club']);
        $pam = $this->contact($vault, 'Pam');
        $angela = $this->contact($vault, 'Angela');
        $this->contact($vault, 'Toby');
        GroupMember::factory()->create(['group_id' => $committee->id, 'contact_id' => $pam->id]);
        GroupMember::factory()->create(['group_id' => $club->id, 'contact_id' => $pam->id]);
        GroupMember::factory()->create(['group_id' => $committee->id, 'contact_id' => $angela->id]);

        $this->assertSame(['Angela', 'Pam'], $this->matching($user, $vault, 'belongs_to_any_of', [$committee->uuid, $club->uuid]));
        $this->assertSame(['Pam'], $this->matching($user, $vault, 'belongs_to_all_of', [$committee->uuid, $club->uuid]));
        $this->assertSame(['Angela', 'Toby'], $this->matching($user, $vault, 'belongs_to_none_of', [$club->uuid]));
        $this->assertSame(['Toby'], $this->matching($user, $vault, 'has_none'));
    }

    #[Test]
    public function it_puts_a_condition_on_hold_when_its_group_is_deleted(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $group = Group::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id]);
        $tree = ['match' => 'all', 'conditions' => [['criterion' => 'group', 'operator' => 'belongs_to_any_of', 'value' => [$group->uuid]]]];

        $group->delete();

        $this->assertTrue(new FilterDefinition(tree: $tree, scope: new FilterScope(user: $user, vault: $vault))->isOnHold());
    }

    #[Test]
    public function it_is_not_offered_while_groups_are_off(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $user->account->features()->deactivate('groups');
        Feature::flushCache();

        $tree = ['match' => 'all', 'conditions' => [['criterion' => 'group', 'operator' => 'has_any']]];

        $this->assertTrue(new FilterDefinition(tree: $tree, scope: new FilterScope(user: $user, vault: $vault))->isOnHold());
    }

    /**
     * @param  list<string>|null  $value
     * @return list<string>
     */
    private function matching(User $user, Vault $vault, string $operator, ?array $value = null): array
    {
        return $this->namesMatching($user, $vault, ['match' => 'all', 'conditions' => [['criterion' => 'group', 'operator' => $operator, 'value' => $value]]]);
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
