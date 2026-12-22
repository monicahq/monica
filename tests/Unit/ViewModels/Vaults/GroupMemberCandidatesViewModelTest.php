<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Models\Contact;
use App\Models\Group;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\GroupMemberCandidatesViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class GroupMemberCandidatesViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_offers_the_people_in_the_order_of_the_language_of_the_account(): void
    {
        $user = User::factory()->create(['locale' => 'fr_FR']);
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $group = Group::factory()->create(['vault_id' => $vault->id]);
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Dwight', 'last_name' => 'Schrute']);
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Erin', 'last_name' => 'Élan']);

        $candidates = new GroupMemberCandidatesViewModel(user: $user, vault: $vault, group: $group, query: '')->candidates();

        $this->assertSame(['Erin Élan', 'Dwight Schrute'], array_column($candidates, 'name'));
    }
}
