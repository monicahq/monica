<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\Contact;
use App\Models\SmartList;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SmartListControllerTest extends TestCase
{
    use RefreshDatabase;

    private const string FAVOURITES = '{"match":"all","conditions":[{"criterion":"favourite","operator":"is_true"}]}';

    #[Test]
    public function it_searches_for_a_related_contact_only_in_the_current_vault(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $otherVault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Zelda', 'last_name' => 'Match']);
        Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Zelda', 'last_name' => 'Archived', 'is_archived' => true]);
        Contact::factory()->create(['vault_id' => $otherVault->id, 'first_name' => 'Zelda', 'last_name' => 'Elsewhere']);

        $this->actingAs($user)->get(route('smartLists.contactChoices.index', ['vault' => $vault, 'query' => 'Zelda']))
            ->assertOk()
            ->assertSee('Zelda Match')
            ->assertDontSee('Zelda Archived')
            ->assertDontSee('Zelda Elsewhere');
    }

    #[Test]
    public function it_invites_to_write_the_first_list(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();

        $this->actingAs($user)->get(route('smartLists.index', $vault))
            ->assertOk()
            ->assertSee('No smart list yet')
            ->assertSee(route('smartLists.new', $vault))
            ->assertSee(route('smartLists.new', ['vault' => $vault, 'suggestion' => 'upcoming-birthdays']));
    }

    #[Test]
    public function it_opens_the_first_list_when_there_is_one(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'position' => 1]);

        $this->actingAs($user)->get(route('smartLists.index', $vault))
            ->assertRedirect(route('smartLists.show', ['vault' => $vault, 'smartList' => $smartList]));
    }

    #[Test]
    public function it_shows_the_builder(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();

        $this->actingAs($user)->get(route('smartLists.new', $vault))
            ->assertOk()
            ->assertSee('New smart list')
            ->assertSee('x-data="smartListBuilder(', false)
            ->assertSee(route('smartLists.preview.show', $vault));
    }

    #[Test]
    public function it_saves_a_list(): void
    {
        Queue::fake();
        [$user, $vault] = $this->vaultOfSomebody();

        $response = $this->actingAs($user)->post(route('smartLists.create', $vault), [
            'name' => 'Finer things club',
            'colour' => '#3f5fd0',
            'icon' => 'star',
            'template_scope' => 'all',
            'definition' => self::FAVOURITES,
        ]);

        $smartList = SmartList::query()->where('name', 'Finer things club')->firstOrFail();

        $response->assertRedirect(route('smartLists.show', ['vault' => $vault, 'smartList' => $smartList]));
        $response->assertSessionHas('status', 'The smart list Finer things club is saved.');
    }

    #[Test]
    public function it_refuses_a_list_without_a_name_or_a_scope(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();

        $this->actingAs($user)->post(route('smartLists.create', $vault), ['name' => '', 'colour' => '#3f5fd0', 'definition' => self::FAVOURITES])
            ->assertSessionHasErrors(['name', 'template_scope']);
    }

    #[Test]
    public function it_brings_a_refusal_of_the_definition_back_to_the_form(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();

        $this->actingAs($user)->post(route('smartLists.create', $vault), [
            'name' => 'Finer things club',
            'colour' => '#3f5fd0',
            'template_scope' => 'all',
            'definition' => '{"match":"all","conditions":[]}',
        ])->assertSessionHasErrors(['definition' => 'Add at least one condition.']);
    }

    #[Test]
    public function it_shows_the_people_a_list_gathers(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club']);

        $this->actingAs($user)->get(route('smartLists.show', ['vault' => $vault, 'smartList' => $smartList]))
            ->assertOk()
            ->assertSee('Finer things club');
    }

    #[Test]
    public function it_opens_a_list_for_editing(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club']);

        $this->actingAs($user)->get(route('smartLists.edit', ['vault' => $vault, 'smartList' => $smartList]))
            ->assertOk()
            ->assertSee('Edit Finer things club')
            ->assertSee(route('smartLists.update', ['vault' => $vault, 'smartList' => $smartList]));
    }

    #[Test]
    public function it_updates_a_list(): void
    {
        Queue::fake();
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id]);

        $this->actingAs($user)->put(route('smartLists.update', ['vault' => $vault, 'smartList' => $smartList]), [
            'name' => 'Dunder Mifflin infinity',
            'colour' => '#3f5fd0',
            'template_scope' => 'all',
            'definition' => self::FAVOURITES,
        ])
            ->assertRedirect(route('smartLists.show', ['vault' => $vault, 'smartList' => $smartList]))
            ->assertSessionHas('status', 'The smart list is saved.');

        $this->assertSame('Dunder Mifflin infinity', $smartList->refresh()->name);
    }

    #[Test]
    public function it_deletes_a_list(): void
    {
        Queue::fake();
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club']);

        $this->actingAs($user)->delete(route('smartLists.destroy', ['vault' => $vault, 'smartList' => $smartList]))
            ->assertRedirect(route('smartLists.index', $vault))
            ->assertSessionHas('status', 'The smart list Finer things club is deleted. Nobody it listed was touched.');

        $this->assertModelMissing($smartList);
    }

    #[Test]
    public function it_answers_not_found_while_smart_lists_are_off(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $user->account->features()->deactivate('smart-lists');
        Feature::flushCache();

        $this->actingAs($user)->get(route('smartLists.index', $vault))->assertNotFound();
    }

    /** @return array{0: User, 1: Vault} */
    private function vaultOfSomebody(): array
    {
        $user = User::factory()->create();

        return [$user, Vault::factory()->create(['account_id' => $user->account_id])];
    }
}
