<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Components;

use App\Models\Account;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class VaultSwitcherTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_opens_a_list_of_every_vault_given_without_people_counts(): void
    {
        $account = Account::factory()->create();
        $here = Vault::factory()->create(['account_id' => $account->id, 'name' => 'Dunder Mifflin']);
        $other = Vault::factory()->create(['account_id' => $account->id, 'name' => 'Vance Refrigeration', 'contact_count' => 4]);

        $rendered = $this->blade('<x-vault.switcher :vault="$vault" :vaults="$vaults" />', ['vault' => $here, 'vaults' => $account->vaults()->get()]);

        $rendered->assertSee('aria-expanded', escape: false);
        $rendered->assertSee('aria-controls="vault-switcher-'.$here->id.'"', escape: false);
        $rendered->assertSee('Switch to another vault');
        $rendered->assertSee(route('vaults.show', $other), escape: false);
        $rendered->assertDontSee('4 people');
        $rendered->assertSee('aria-current="true"', escape: false);
        $rendered->assertSee(route('vaults.new'), escape: false);
    }

    #[Test]
    public function it_says_the_account_is_on_the_free_plan_only_when_it_is(): void
    {
        $vault = Vault::factory()->create(['name' => 'Dunder Mifflin']);
        $data = ['vault' => $vault, 'vaults' => Vault::query()->whereKey($vault->id)->get()];

        $this->blade('<x-vault.switcher :vault="$vault" :vaults="$vaults" :is-free="true" />', $data)->assertSee('Free');
        $this->blade('<x-vault.switcher :vault="$vault" :vaults="$vaults" />', $data)->assertDontSee('Free');
    }
}
