<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Settings\Account\RelationshipTypes;

use App\Models\RelationshipCategory;
use App\Models\RelationshipType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RelationshipTypePositionControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_moves_a_type_inside_its_category(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        $category = RelationshipCategory::factory()->create(['account_id' => $user->account_id]);
        $first = RelationshipType::factory()->create([
            'account_id' => $user->account_id,
            'relationship_category_id' => $category->id,
            'name' => 'Sibling',
            'position' => 1,
        ]);
        $second = RelationshipType::factory()->create([
            'account_id' => $user->account_id,
            'relationship_category_id' => $category->id,
            'name' => 'Cousin',
            'position' => 2,
        ]);

        $this->actingAs($user)->put(route('settings.relationshipTypePosition.update', $second), ['position' => 1])
            ->assertRedirect(route('settings.relationshipTypes.index'))
            ->assertSessionHas('status');

        $this->assertEquals(1, $second->refresh()->position);
        $this->assertEquals(2, $first->refresh()->position);
    }

    #[Test]
    public function it_refuses_a_position_below_one(): void
    {
        $user = User::factory()->create();
        $type = RelationshipType::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)->put(route('settings.relationshipTypePosition.update', $type), ['position' => 0])
            ->assertSessionHasErrors(['position']);
    }

    #[Test]
    public function it_offers_a_button_to_move_a_type_and_keeps_the_focus_on_it(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        $category = RelationshipCategory::factory()->create(['account_id' => $user->account_id]);
        foreach (['Sibling', 'Cousin', 'Godparent'] as $index => $name) {
            $types[] = RelationshipType::factory()->create([
                'account_id' => $user->account_id,
                'relationship_category_id' => $category->id,
                'name' => $name,
                'position' => $index + 1,
            ]);
        }

        $this->actingAs($user)->get(route('settings.relationshipTypes.index'))
            ->assertOk()
            ->assertDontSee('aria-label="Move Sibling above', false)
            ->assertSeeInOrder([
                'aria-label="Move Sibling below Cousin"',
                'value="1"', 'value="up"', 'aria-label="Move Cousin above Sibling"',
                'value="3"', 'value="down"', 'aria-label="Move Cousin below Godparent"',
            ], false)
            ->assertDontSee('aria-label="Move Godparent below', false)
            ->assertDontSee('x-autofocus', false);

        $this->followingRedirects()
            ->put(route('settings.relationshipTypePosition.update', $types[0]), ['position' => 2, 'direction' => 'down'])
            ->assertSeeInOrder(['aria-label="Move Sibling below Godparent"', 'x-autofocus', 'aria-label="Move Godparent above Sibling"'], false);

        $this->followingRedirects()
            ->put(route('settings.relationshipTypePosition.update', $types[0]), ['position' => 3, 'direction' => 'down'])
            ->assertSeeInOrder(['aria-label="Move Godparent below Sibling"', 'aria-label="Move Sibling above Godparent"', 'x-autofocus'], false);

        $this->followingRedirects()
            ->put(route('settings.relationshipTypePosition.update', $types[0]), ['position' => 2, 'direction' => 'up'])
            ->assertSeeInOrder(['aria-label="Move Sibling above Cousin"', 'x-autofocus', 'aria-label="Move Sibling below Godparent"'], false);

        $this->followingRedirects()
            ->put(route('settings.relationshipTypePosition.update', $types[0]), ['position' => 1, 'direction' => 'up'])
            ->assertSeeInOrder(['aria-label="Move Sibling below Cousin"', 'x-autofocus', 'aria-label="Move Cousin above Sibling"'], false);
    }

    #[Test]
    public function it_refuses_an_unknown_direction(): void
    {
        $user = User::factory()->create();
        $type = RelationshipType::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)->put(route('settings.relationshipTypePosition.update', $type), ['position' => 1, 'direction' => 'sideways'])
            ->assertSessionHasErrors(['direction']);
    }
}
