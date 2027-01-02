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

final class BreadcrumbVaultTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_always_starts_at_the_vault(): void
    {
        $vault = Vault::factory()->create(['name' => 'Dunder Mifflin']);

        $this->blade('<x-breadcrumb.vault :vault="$vault" />', ['vault' => $vault])
            ->assertSee('Dunder Mifflin')
            ->assertSee('aria-current="page"', escape: false);
    }

    #[Test]
    public function the_vault_becomes_a_link_once_something_follows_it(): void
    {
        $vault = Vault::factory()->create(['name' => 'Dunder Mifflin']);

        $this->blade(
            '<x-breadcrumb.vault :vault="$vault" :items="[[\'label\' => \'People\']]" />',
            ['vault' => $vault],
        )
            ->assertSee(route('vaults.show', $vault), escape: false)
            ->assertSee('Dunder Mifflin')
            ->assertSee('People');
    }

    #[Test]
    public function the_crumb_offers_no_switcher_which_the_column_holds(): void
    {
        $account = Account::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $account->id, 'name' => 'Dunder Mifflin']);
        Vault::factory()->create(['account_id' => $account->id, 'name' => 'Vance Refrigeration']);

        $rendered = $this->blade(
            '<x-breadcrumb.vault :vault="$vault" :items="[[\'label\' => \'People\']]" />',
            ['vault' => $vault],
        );

        $rendered->assertSee('Dunder Mifflin');
        $rendered->assertDontSee('aria-expanded', escape: false);
        $rendered->assertDontSee('Vance Refrigeration');
    }

    #[Test]
    public function the_screen_you_are_on_is_named_but_does_not_lead_anywhere(): void
    {
        $vault = Vault::factory()->create(['name' => 'Dunder Mifflin']);

        $rendered = $this->blade(
            '<x-breadcrumb.vault :vault="$vault" :items="[[\'label\' => \'People\', \'url\' => \'/people\'], [\'label\' => \'Michael Scott\', \'url\' => \'/michael\']]" />',
            ['vault' => $vault],
        );

        $rendered->assertSee('href="/people"', escape: false);
        $rendered->assertDontSee('href="/michael"', escape: false);
        $rendered->assertSee('aria-current="page"', escape: false);
    }
}
