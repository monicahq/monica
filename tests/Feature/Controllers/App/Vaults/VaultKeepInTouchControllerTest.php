<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class VaultKeepInTouchControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string}> */
    public static function views(): array
    {
        return [
            'needs attention' => ['keepInTouch.index'],
            'upcoming' => ['keepInTouch.upcoming'],
            'all' => ['keepInTouch.all'],
        ];
    }

    #[Test]
    #[DataProvider('views')]
    public function it_shows_every_view(string $route): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)->get(route($route, $vault))
            ->assertOk()
            ->assertSee('Keep in touch')
            ->assertSee('Needs attention');
    }

    #[Test]
    public function it_offers_the_quick_actions_of_somebody_who_needs_attention(): void
    {
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $creed = Contact::factory()->create([
            'vault_id' => $vault->id,
            'first_name' => 'Creed',
            'last_name' => 'Bratton',
            'last_interaction_at' => '2026-09-01',
        ]);
        ContactRhythm::factory()->create(['contact_id' => $creed->id]);

        $this->actingAs($user)->get(route('keepInTouch.index', $vault))
            ->assertOk()
            ->assertSee('Creed Bratton')
            ->assertSee('action="'.route('contacts.rhythm.snooze.update', ['vault' => $vault, 'contact' => $creed]).'"', false)
            ->assertSee('name="return" value="needs_attention"', false)
            ->assertSee('aria-label="Turn off Keep in touch with Creed Bratton"', false);
    }
}
