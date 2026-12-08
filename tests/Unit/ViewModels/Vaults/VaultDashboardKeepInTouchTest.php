<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Unit\ViewModels\Vaults;

use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\KeepInTouchRow;
use App\ViewModels\Vaults\VaultDashboardKeepInTouch;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class VaultDashboardKeepInTouchTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_five_people_the_longest_waiting_first_and_counts_the_rest(): void
    {
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        foreach (['Phyllis' => '2026-06-01', 'Ryan' => '2026-05-01', 'Kelly' => '2026-07-01', 'Toby' => '2026-08-01', 'Darryl' => '2026-09-01', 'Erin' => '2026-10-01', 'Gabe' => '2026-10-15'] as $name => $lastInTouch) {
            $contact = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => $name, 'last_name' => null, 'last_interaction_at' => $lastInTouch]);
            ContactRhythm::factory()->create(['contact_id' => $contact->id]);
        }

        $block = new VaultDashboardKeepInTouch(user: $user, vault: $vault);

        $this->assertSame(7, $block->count());
        $this->assertSame(['Ryan', 'Phyllis', 'Kelly', 'Toby', 'Darryl'], $block->rows()->map(fn (KeepInTouchRow $row): string => $row->name())->all());
        $this->assertSame('2 more people', $block->moreLine());
    }

    #[Test]
    public function it_is_not_offered_in_a_vault_where_nobody_has_a_rhythm(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id]);

        $block = new VaultDashboardKeepInTouch(user: $user, vault: $vault);

        $this->assertFalse($block->isOffered());
        $this->assertNull($block->moreLine());
    }
}
