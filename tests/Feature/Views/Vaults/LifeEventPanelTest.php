<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Vaults;

use App\Actions\CreateLifeEvent;
use App\Actions\ReplaceLifeEventTypeFields;
use App\Enums\FieldTypeEnum;
use App\Models\Contact;
use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use App\Models\User;
use App\Models\Vault;
use App\ViewModels\Vaults\LifeEventFormBlock;
use Carbon\CarbonImmutable;
use Dom\Element;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LifeEventPanelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_names_the_switch_and_each_choice_of_the_details_step(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();
        $meal = $this->lifeEventTypeAsking($user, 'Meal');

        new ReplaceLifeEventTypeFields(
            user: $user,
            lifeEventType: $meal,
            groups: [],
            fields: [[
                'key' => null,
                'group' => '',
                'label' => 'Occasion',
                'type' => FieldTypeEnum::Radio->value,
                'is_required' => false,
                'help_text' => null,
                'settings' => [],
                'choices' => ['Birthday', 'Catch-up'],
            ]],
        )->execute();

        $occasion = $meal->refresh()->structure->publishedVersion->inputFields()->firstOrFail();

        $lifeEvent = new CreateLifeEvent(
            user: $user,
            vault: $vault,
            contact: $jim,
            lifeEventType: $meal,
            happenedOn: CarbonImmutable::parse('2026-11-11'),
        )->execute();

        $response = $this->actingAs($user)
            ->get(route('contacts.lifeEvents.edit', ['vault' => $vault, 'contact' => $jim, 'lifeEvent' => $lifeEvent]))
            ->assertOk();

        $response->assertSee('for="user-was-there"', escape: false);
        $response->assertSee('role="switch"', escape: false);
        $response->assertSee('name="user_was_there"', escape: false);
        $response->assertSee('I was there');
        $response->assertSee('Who else was there');
        $response->assertSee('name="duration_in_minutes"', escape: false);
        $response->assertSee('role="radiogroup"', escape: false);
        $response->assertSee('aria-labelledby="life-event-field-'.$occasion->id.'-label"', escape: false);
        $response->assertSee('Not recorded');
        $response->assertSee('Catch-up');
    }

    #[Test]
    public function it_asks_whether_we_met_in_person_with_three_named_choices_and_a_status_for_the_change(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();

        $response = $this->actingAs($user)
            ->get(route('contacts.lifeEvents.new', ['vault' => $vault, 'contact' => $jim]))
            ->assertOk();

        $response->assertSee('We met in person');
        $response->assertSee('Yes, in person');
        $response->assertSee('No, remotely');
        $response->assertSee('Not specified');
        $response->assertSee('name="is_in_person"', escape: false);
        $response->assertSee('<output id="meeting-mode-note"', escape: false);
        $response->assertSee('aria-live="polite"', escape: false);
    }

    #[Test]
    public function it_closes_the_search_for_people_on_escape_and_keeps_the_life_event(): void
    {
        Queue::fake();

        [$user, $vault, $jim] = $this->jim();

        $this->actingAs($user)
            ->get(route('contacts.lifeEvents.new', ['vault' => $vault, 'contact' => $jim]))
            ->assertOk()
            ->assertSee('x-on:keydown.escape.stop="adding = false; $nextTick(() => $refs.addPersonButton.focus())"', escape: false);
    }

    #[Test]
    public function it_leaves_the_page_through_links_rather_than_closing_inline_when_it_stands_alone(): void
    {
        [$user, $vault, $jim] = $this->jim();
        Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Michael', 'is_me' => true]);

        $this->actingAs($user)
            ->get(route('contacts.lifeEvents.new', ['vault' => $vault, 'contact' => $jim]))
            ->assertOk()
            ->assertSee('x-target="contact-timeline"', escape: false)
            ->assertSee('x-on:keydown.escape="cancel($el)"', escape: false)
            ->assertSee('x-on:click="cancel($el)"', escape: false);

        $this->actingAs($user)
            ->get(route('vaults.lifeEvents.new', $vault))
            ->assertOk()
            ->assertSee('x-data="lifeEventPanel(', escape: false)
            ->assertSee('action="'.route('vaults.lifeEvents.create', $vault).'"', escape: false)
            ->assertDontSee('x-target="contact-timeline"', escape: false)
            ->assertDontSee('cancel($el)', escape: false);
    }

    #[Test]
    public function it_folds_every_type_behind_a_named_disclosure_only_when_some_are_suggested(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $category = LifeEventCategory::factory()->create(['account_id' => $user->account_id]);
        LifeEventType::factory()->create(['account_id' => $user->account_id, 'life_event_category_id' => $category->id]);
        $url = route('contacts.lifeEvents.new', ['vault' => $vault, 'contact' => $jim]);

        $this->actingAs($user)
            ->get($url)
            ->assertOk()
            ->assertDontSee('aria-controls="life-event-catalogue"', escape: false)
            ->assertDontSee('x-show="catalogueOpen"', escape: false);

        LifeEventType::factory()->count(LifeEventFormBlock::SUGGESTED_TYPE_LIMIT)->create(['account_id' => $user->account_id, 'life_event_category_id' => $category->id]);

        $this->actingAs($user)
            ->get($url)
            ->assertOk()
            ->assertSee('aria-labelledby="life-event-suggested-types"', escape: false)
            ->assertSee('x-bind:aria-expanded="catalogueOpen ? \'true\' : \'false\'"', escape: false)
            ->assertSee('aria-controls="life-event-catalogue"', escape: false)
            ->assertSee('x-show="catalogueOpen"', escape: false)
            ->assertSeeInOrder([__('Suggestions'), __('All types')]);
    }

    #[Test]
    public function it_keeps_the_details_step_inside_the_form_when_types_are_suggested(): void
    {
        [$user, $vault, $jim] = $this->jim();
        $category = LifeEventCategory::factory()->create(['account_id' => $user->account_id]);
        LifeEventType::factory()->count(LifeEventFormBlock::SUGGESTED_TYPE_LIMIT + 1)->create(['account_id' => $user->account_id, 'life_event_category_id' => $category->id]);

        $html = (string) $this->actingAs($user)
            ->get(route('contacts.lifeEvents.new', ['vault' => $vault, 'contact' => $jim]))
            ->assertOk()
            ->getContent();

        $this->assertInstanceOf(Element::class, HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('#life-event-panel form #life-event-date'));
    }

    /** @return array{0: User, 1: Vault, 2: Contact} */
    private function jim(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['account_id' => $user->account_id, 'vault_id' => $vault->id, 'first_name' => 'Jim']);

        return [$user, $vault, $jim];
    }
}
