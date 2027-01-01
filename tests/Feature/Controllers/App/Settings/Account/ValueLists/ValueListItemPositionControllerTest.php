<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Settings\Account\ValueLists;

use App\Models\User;
use App\Models\ValueList;
use App\Models\ValueListItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ValueListItemPositionControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_moves_a_value_and_renumbers_the_rest(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $list = ValueList::factory()->create(['account_id' => $user->account_id]);

        $salesman = ValueListItem::factory()->create([
            'account_id' => $user->account_id,
            'value_list_id' => $list->id,
            'label' => 'Salesman',
            'position' => 1,
        ]);
        $receptionist = ValueListItem::factory()->create([
            'account_id' => $user->account_id,
            'value_list_id' => $list->id,
            'label' => 'Receptionist',
            'position' => 2,
        ]);
        $manager = ValueListItem::factory()->create([
            'account_id' => $user->account_id,
            'value_list_id' => $list->id,
            'label' => 'Regional manager',
            'position' => 3,
        ]);

        $response = $this->actingAs($user)->put(route('settings.valueListItemPosition.update', $manager->id), [
            'position' => '1',
        ]);

        $response->assertRedirect(route('settings.valueLists.index'));
        $response->assertSessionHas('status', '“Regional manager” is moved to position 1.');
        $response->assertSessionHas('moved', $manager->id);
        $response->assertSessionHas('direction', 'up');

        $this->assertSame(1, $manager->refresh()->position);
        $this->assertSame(2, $salesman->refresh()->position);
        $this->assertSame(3, $receptionist->refresh()->position);
    }

    #[Test]
    public function it_offers_buttons_to_move_a_value_and_keeps_the_focus_on_the_one_that_moved(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $list = ValueList::factory()->create(['account_id' => $user->account_id]);

        foreach (['Salesman', 'Receptionist', 'Regional manager'] as $index => $label) {
            ValueListItem::factory()->create([
                'account_id' => $user->account_id,
                'value_list_id' => $list->id,
                'label' => $label,
                'position' => $index + 1,
            ]);
        }

        $receptionist = ValueListItem::query()->where('position', 2)->sole();

        $this->actingAs($user)->get(route('settings.valueLists.index'))
            ->assertDontSee('aria-label="Move Salesman up"', escape: false)
            ->assertSee('aria-label="Move Salesman down"', escape: false)
            ->assertSee('aria-label="Move Receptionist up"', escape: false)
            ->assertSee('aria-label="Move Receptionist down"', escape: false)
            ->assertSee('aria-label="Move Regional manager up"', escape: false)
            ->assertDontSee('aria-label="Move Regional manager down"', escape: false);

        $content = (string) $this->actingAs($user)
            ->followingRedirects()
            ->put(route('settings.valueListItemPosition.update', $receptionist->id), ['position' => '1'])
            ->assertDontSee('aria-label="Move Receptionist up"', escape: false)
            ->getContent();

        $this->assertSame(1, substr_count($content, 'x-autofocus='));
        $this->assertMatchesRegularExpression('/<button[^>]*(x-autofocus=[^>]*aria-label="Move Receptionist down"|aria-label="Move Receptionist down"[^>]*x-autofocus=)/', $content);
    }

    #[Test]
    public function it_knows_which_way_a_value_moved_when_deleted_values_left_a_gap(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $list = ValueList::factory()->create(['account_id' => $user->account_id]);

        foreach ([1, 5, 6, 7] as $position) {
            ValueListItem::factory()->create([
                'account_id' => $user->account_id,
                'value_list_id' => $list->id,
                'position' => $position,
            ]);
        }

        $second = ValueListItem::query()->where('position', 5)->sole();

        $this->actingAs($user)->put(route('settings.valueListItemPosition.update', $second->id), ['position' => '3'])
            ->assertSessionHas('direction', 'down');

        $this->assertSame(3, $second->refresh()->position);
    }

    #[Test]
    public function it_refuses_a_position_below_one(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $item = ValueListItem::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)->put(route('settings.valueListItemPosition.update', $item->id), ['position' => '0'])
            ->assertSessionHasErrors('position');
    }

    #[Test]
    public function it_refuses_to_move_a_value_in_another_account(): void
    {
        Queue::fake();

        $michael = User::factory()->create();
        $dwight = User::factory()->create();
        $item = ValueListItem::factory()->create([
            'account_id' => $dwight->account_id,
            'position' => 2,
        ]);

        $this->actingAs($michael)->put(route('settings.valueListItemPosition.update', $item->id), ['position' => '1'])
            ->assertNotFound();

        $this->assertSame(2, $item->refresh()->position);
    }
}
