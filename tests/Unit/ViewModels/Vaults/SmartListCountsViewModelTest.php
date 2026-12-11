<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Models\Contact;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\SmartListCountsViewModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SmartListCountsViewModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_counts_each_list_and_warns_for_a_list_on_hold(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id, 'account_id' => $user->account_id, 'first_name' => 'Pam', 'is_favourite' => true]);
        $counted = SmartList::factory()->create(['vault_id' => $vault->id, 'definition' => ['match' => 'all', 'conditions' => [['criterion' => 'favourite', 'operator' => 'is_true']]]]);
        $held = SmartList::factory()->create(['vault_id' => $vault->id, 'definition' => ['match' => 'all', 'conditions' => [['criterion' => 'beets']]]]);

        $counts = collect(new SmartListCountsViewModel(user: $user, vault: $vault)->counts())->keyBy('id');

        $this->assertSame(1, $counts[$counted->uuid]['count']);
        $this->assertNull($counts[$held->uuid]['count']);
        $this->assertSame('On hold: a condition needs correcting.', $counts[$held->uuid]['warning']);
    }
}
