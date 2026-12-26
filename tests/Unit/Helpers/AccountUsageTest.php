<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\Helpers;

use App\Helpers\AccountUsage;
use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AccountUsageTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shares_the_totals_of_one_account_on_one_screen(): void
    {
        request()->setRouteResolver(fn (): Route => new Route('GET', 'vaults', []));
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id]);
        $account = $user->account;
        $other = User::factory()->create()->account;

        AccountUsage::for($account)->setVaultCount(1);
        DB::enableQueryLog();
        $this->assertSame(1, AccountUsage::for($account)->contactCount());
        $this->assertSame(1, AccountUsage::for($account)->contactCount());
        $this->assertSame(1, AccountUsage::for($account)->vaultCount());
        $this->assertCount(1, DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertSame(0, AccountUsage::for($other)->vaultCount());
        $this->assertSame(0, AccountUsage::for($other)->contactCount());
    }

    #[Test]
    public function it_checks_the_current_totals_for_each_creation_in_a_write_request(): void
    {
        request()->setMethod('POST');
        request()->setRouteResolver(fn (): Route => new Route('POST', 'vaults', []));
        config(['monica.free_contact_limit' => 1, 'monica.free_vault_limit' => 1]);
        $user = User::factory()->create();

        $this->assertTrue($user->can('create', Vault::class));
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $this->assertFalse($user->can('create', Vault::class));

        $this->assertTrue($user->can('create', Contact::class));
        Contact::factory()->create(['vault_id' => $vault->id]);
        $this->assertFalse($user->can('create', Contact::class));
    }
}
