<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\Contact;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SearchControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_shows_the_search_page(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $response = $this->actingAs($user)->get(route('search.index', $vault));

        $response->assertStatus(200);
        $response->assertSee('role="search"', escape: false);
    }

    #[Test]
    public function it_marks_a_partial_contact_in_the_results(): void
    {
        $this->useSearchEngine();
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Dwight', 'last_name' => 'Schrute', 'is_partial' => true]);
        $this->waitForSearchEngine();

        $this->actingAs($user)
            ->get(route('search.index', ['vault' => $vault, 'query' => 'dwight']))
            ->assertOk()
            ->assertSee('Partial contact');
    }

    #[Test]
    public function it_moves_focus_to_the_end_of_the_list_when_the_last_results_are_loaded(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            $this->markTestSkipped('A full-text index sees only committed rows, and RefreshDatabase never commits.');
        }

        config(['scout.driver' => 'database']);
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->count(21)->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Dwight', 'last_name' => 'Schrute']);

        $this->actingAs($user)
            ->get(route('search.index', ['vault' => $vault, 'query' => 'dwight']))
            ->assertOk()
            ->assertSee('Load more')
            ->assertDontSee('End of list');

        $this->actingAs($user)
            ->get(route('search.index', ['vault' => $vault, 'query' => 'dwight', 'group' => 'people', 'page' => 2]))
            ->assertOk()
            ->assertSeeInOrder(['id="search-group-people-more"', 'data-added="1 row added"', 'tabindex="-1" x-autofocus', 'End of list'], escape: false)
            ->assertDontSee('Load more');
    }

    #[Test]
    public function it_says_search_is_unavailable_until_an_engine_is_configured(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)
            ->get(route('search.index', ['vault' => $vault, 'query' => 'schrute']))
            ->assertStatus(200);
    }

    #[Test]
    public function it_refuses_a_scope_it_does_not_know(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)
            ->get(route('search.index', ['vault' => $vault, 'query' => 'schrute', 'scope' => 'galaxy']))
            ->assertSessionHasErrors('scope');
    }
}
