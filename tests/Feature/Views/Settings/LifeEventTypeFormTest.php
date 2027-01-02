<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views\Settings;

use App\Actions\CreateLifeEventType;
use App\Actions\ReplaceLifeEventTypeFields;
use App\Models\LifeEventCategory;
use App\Models\LifeEventType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LifeEventTypeFormTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_offers_the_type_or_retires_it_from_the_header(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        LifeEventCategory::factory()->create(['account_id' => $user->account_id]);

        $response = $this->actingAs($user)->get(route('settings.lifeEventTypes.new'));

        $response->assertSee('role="switch"', false);
        $response->assertSee('name="is_active"', false);
        $response->assertSee('form="life-event-type-form"', false);
        $response->assertSee('aria-describedby="life-event-type-availability"', false);
        $response->assertSee('id="life-event-type-availability"', false);
    }

    #[Test]
    public function it_edits_the_fields_on_the_same_screen(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        LifeEventCategory::factory()->create(['account_id' => $user->account_id]);

        $response = $this->actingAs($user)->get(route('settings.lifeEventTypes.new'));

        $response->assertSee('x-data="lifeEventTypeFields"', false);
        $response->assertSee('data-field-editor', false);
        $response->assertSee('@click="addBlock($el)"', false);
        $response->assertSee('data-block-template', false);
        $response->assertSee('data-field-template', false);
        $response->assertSee('data-choice-template', false);
    }

    #[Test]
    public function it_announces_the_block_a_field_is_moved_into(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        LifeEventCategory::factory()->create(['account_id' => $user->account_id]);

        $html = $this->actingAs($user)->get(route('settings.lifeEventTypes.new'))->getContent();

        $this->assertStringContainsString('<output x-text="announcement" aria-live="polite"', $html);
        $this->assertMatchesRegularExpression('/name="groups\[__ref__\]\[name\]"[^>]*data-block-name/', $html);
        $this->assertMatchesRegularExpression('/data-block-name[^>]*>Not in a block</', $html);
    }

    #[Test]
    public function it_draws_a_row_with_the_settings_of_its_own_kind_and_keeps_the_others_in_templates(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = LifeEventCategory::factory()->create(['account_id' => $user->account_id]);

        $type = new CreateLifeEventType(
            user: $user,
            lifeEventCategory: $category,
            name: 'Beet harvest',
        )->execute();

        new ReplaceLifeEventTypeFields(
            user: $user,
            lifeEventType: $type,
            groups: [],
            fields: [[
                'key' => null,
                'group' => '',
                'label' => 'Variety',
                'type' => 'text',
                'is_required' => false,
                'help_text' => null,
                'settings' => ['placeholder' => 'Detroit Dark Red'],
                'choices' => [],
            ]],
        )->execute();

        $html = $this->actingAs($user)->get(route('settings.lifeEventTypes.edit', $type))->getContent();

        preg_match_all('/name="fields\[f\d+\]\[settings\]\[([a-z_]+)\]"/', $html, $sent);

        $this->assertEqualsCanonicalizing(['placeholder', 'max_length'], $sent[1]);
        $this->assertStringContainsString('@change="pickKind($el)"', $html);
        $this->assertStringContainsString('data-settings-template="number"', $html);
        $this->assertStringContainsString('data-mark-template="number"', $html);
    }

    #[Test]
    public function it_points_a_refused_delete_at_its_reason(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $type = LifeEventType::factory()->supplied()->create(['account_id' => $user->account_id]);

        $response = $this->actingAs($user)->get(route('settings.lifeEventTypes.edit', $type));

        $response->assertSee('aria-describedby="life-event-type-delete-reason"', false);
        $response->assertSee('id="life-event-type-delete-reason"', false);
    }
}
