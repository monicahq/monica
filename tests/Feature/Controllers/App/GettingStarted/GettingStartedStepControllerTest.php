<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\GettingStarted;

use App\Models\Contact;
use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use App\Models\RelationshipType;
use App\Models\StructureVersion;
use App\Models\Template;
use App\Models\User;
use App\Models\Vault;
use App\Models\VaultDefaultTemplate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class GettingStartedStepControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function each_step_leads_to_the_screen_it_is_completed_on(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id]);
        LifeEventType::factory()->create(['account_id' => $user->account_id]);
        LifeEventCategory::factory()->create(['account_id' => $user->account_id]);

        $destinations = [
            'first_contact' => route('contacts.new', $vault),
            'first_life_event' => route('vaults.lifeEvents.new', $vault),
            'first_keep_in_touch' => route('vaults.keepInTouch.index', $vault),
            'first_knowledge_note' => route('knowledge.index', $vault),
            'custom_life_event_type' => route('settings.lifeEventTypes.new'),
        ];

        foreach ($destinations as $step => $destination) {
            $this->actingAs($user)->get(route('gettingStarted.steps.show', ['step' => $step, 'vault' => $vault]))->assertRedirect($destination);
        }
    }

    #[Test]
    public function the_template_step_leads_to_the_default_template_of_the_vault_or_to_the_list(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $address = route('gettingStarted.steps.show', ['step' => 'custom_contact_template', 'vault' => $vault]);

        VaultDefaultTemplate::query()->where('vault_id', $vault->id)->delete();
        $this->actingAs($user)->get($address)->assertRedirect(route('settings.templates.index'));

        $template = Template::factory()->create(['account_id' => $user->account_id]);
        VaultDefaultTemplate::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'structure_version_id' => StructureVersion::factory()->published()->create(['structure_id' => $template->structure->id])->id,
        ]);
        $this->actingAs($user)->get($address)->assertRedirect(route('settings.templateBuilder.index', $template));
    }

    #[Test]
    public function the_steps_about_somebody_ask_who_first(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        RelationshipType::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)->get(route('gettingStarted.steps.show', ['step' => 'first_relationship', 'vault' => $vault]))
            ->assertOk()
            ->assertSee('Whose relationship do you want to add?');
        $this->actingAs($user)->get(route('gettingStarted.steps.show', ['step' => 'first_manual_reminder', 'vault' => $vault]))
            ->assertOk()
            ->assertSee('Who is this reminder about?');
    }

    #[Test]
    public function without_a_vault_in_the_address_a_step_leads_to_the_default_one(): void
    {
        $user = User::factory()->create();
        Vault::factory()->create(['account_id' => $user->account_id, 'is_default' => false]);
        $default = Vault::factory()->create(['account_id' => $user->account_id, 'is_default' => true]);

        $this->actingAs($user)->get(route('gettingStarted.steps.show', ['step' => 'first_contact']))
            ->assertRedirect(route('contacts.new', $default));
    }

    #[Test]
    public function without_any_vault_a_step_leads_to_the_list_of_vaults(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('gettingStarted.steps.show', ['step' => 'first_knowledge_note']))
            ->assertRedirect(route('vaults.index'));
    }

    #[Test]
    public function keep_in_touch_asks_for_somebody_first_when_nobody_can_have_a_rhythm(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        Contact::factory()->create(['vault_id' => $vault->id, 'is_me' => true]);
        Contact::factory()->create(['vault_id' => $vault->id, 'is_partial' => true]);

        $this->actingAs($user)->get(route('gettingStarted.steps.show', ['step' => 'first_keep_in_touch', 'vault' => $vault]))
            ->assertRedirect(route('contacts.new', ['vault' => $vault, 'getting_started_step' => 'first_keep_in_touch']));
    }

    #[Test]
    public function it_says_the_choices_are_being_prepared_while_the_account_has_none(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        foreach (['first_relationship', 'first_life_event', 'custom_life_event_type'] as $step) {
            $this->actingAs($user)->get(route('gettingStarted.steps.show', ['step' => $step, 'vault' => $vault]))
                ->assertOk()
                ->assertSee('There is nothing to choose from here yet.');
        }
    }

    #[Test]
    public function a_step_that_does_not_exist_is_not_found(): void
    {
        $this->actingAs(User::factory()->create())->get('/getting-started/second_contact')->assertNotFound();
    }

    #[Test]
    public function the_vault_of_another_account_is_not_found(): void
    {
        $vault = Vault::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('gettingStarted.steps.show', ['step' => 'first_contact', 'vault' => $vault]))
            ->assertNotFound();
    }
}
