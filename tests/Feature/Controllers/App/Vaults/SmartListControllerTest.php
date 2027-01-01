<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Exceptions\FilterTimedOut;
use App\Models\Contact;
use App\Models\SmartList;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class SmartListControllerTest extends TestCase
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
    public function it_ties_the_refusal_of_a_list_without_conditions_to_the_button_adding_one(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();

        $this->actingAs($user)->from(route('smartLists.new', $vault))->followingRedirects()->post(route('smartLists.create', $vault), [
            'name' => 'Finer things club',
            'colour' => '#3f5fd0',
            'template_scope' => 'all',
            'definition' => '{"match":"all","conditions":[]}',
        ])
            ->assertSee('\u0022refused\u0022:true', false)
            ->assertSee('id="definition-error"', false)
            ->assertSee('x-bind:aria-describedby="refused && tree.conditions.length === 0 ? \'definition-error\' : (issueOf([]) ? issueId([]) : null)"', false);
    }

    #[Test]
    public function it_repairs_a_scope_after_a_selected_template_disappears(): void
    {
        Queue::fake();
        [$user, $vault] = $this->vaultOfSomebody();
        $remaining = Template::factory()->create(['account_id' => $user->account_id]);
        $removed = Template::factory()->create(['account_id' => $user->account_id]);
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'template_ids' => [$removed->uuid, $remaining->uuid]]);
        $removed->delete();
        $this->assertTrue($smartList->definitionFor($user)->isOnHold());
        $this->actingAs($user)->get(route('smartLists.edit', [$vault, $smartList]))
            ->assertOk()->assertSee('id in missingTemplateIds')->assertSee($removed->uuid);

        $this->put(route('smartLists.update', [$vault, $smartList]), [
            'name' => 'Friends', 'colour' => '#3f5fd0', 'template_scope' => 'some',
            'template_ids' => [$remaining->uuid], 'definition' => self::FAVOURITES,
        ])->assertSessionHasNoErrors();
        $this->assertSame([$remaining->uuid], $smartList->refresh()->template_ids);
        $this->assertTrue($smartList->definitionFor($user)->isSavable());
    }

    #[Test]
    public function it_shows_a_timeout_instead_of_an_empty_list_when_fetching_the_page_after_counting_fails(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id]);
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'is_favourite' => true]);
        $counted = false;
        DB::listen(function (QueryExecuted $query) use (&$counted): void {
            if (! str_contains($query->sql, 'is_favourite')) {
                return;
            }

            if (str_contains($query->sql, 'count(*)')) {
                $counted = true;
            } elseif ($counted && str_contains($query->sql, 'limit')) {
                throw new FilterTimedOut;
            }
        });

        $this->actingAs($user)->get(route('smartLists.show', [$vault, $smartList]))
            ->assertOk()
            ->assertSee('These conditions took too long to compute.')
            ->assertDontSee('Nobody matches, yet');
        $this->assertTrue($counted);
    }

    #[Test]
    public function it_shows_the_people_a_list_gathers(): void
    {
        [$user, $vault] = $this->vaultOfSomebody();
        $smartList = SmartList::factory()->create(['vault_id' => $vault->id, 'name' => 'Finer things club']);

        $attributes = ['account_id' => $user->account_id, 'vault_id' => $vault->id];
        Contact::factory()->favourite()->create([...$attributes, 'first_name' => 'Pam']);
        Contact::factory()->favourite()->deceased()->create([...$attributes, 'first_name' => 'Jim']);
        Contact::factory()->create([...$attributes, 'first_name' => 'Toby', 'is_favourite' => false]);

        $this->actingAs($user)->get(route('smartLists.show', ['vault' => $vault, 'smartList' => $smartList]))
            ->assertOk()
            ->assertSee('Finer things club')
            ->assertSee('Pam')
            ->assertSee('Jim')
            ->assertSee('Deceased')
            ->assertDontSee('Toby');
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

    /** @return array{0: User, 1: Vault} */
    private function vaultOfSomebody(): array
    {
        $user = User::factory()->create();

        return [$user, Vault::factory()->create(['account_id' => $user->account_id])];
    }
}
