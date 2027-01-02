<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Views;

use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class KeepInTouchBoardTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function each_lane_is_a_section_named_by_its_heading(): void
    {
        [$response] = $this->board();

        $response->assertSee('aria-labelledby="keep-in-touch-lane-undecided"', escape: false);
        $response->assertSee('id="keep-in-touch-lane-undecided"', escape: false);
        $response->assertSee('x-data="keepInTouchBoard(', escape: false);
    }

    #[Test]
    public function the_phone_chips_select_their_lane_and_report_which_one_is_pressed(): void
    {
        [$response] = $this->board();

        $response->assertSee('value="weekly"', escape: false);
        $response->assertSee('@click="phoneLane = $el.value"', escape: false);
        $response->assertSee('x-bind:aria-pressed="phoneLane === $el.value"', escape: false);
    }

    #[Test]
    public function each_card_has_a_move_menu_with_its_lane_checked_and_the_way_to_another_rhythm(): void
    {
        [$response, $jim] = $this->board();

        $response->assertSee('aria-label="Move Jim Halpert to another column"', escape: false);
        $response->assertSee('id="keep-in-touch-move-'.$jim->id.'"', escape: false);
        $response->assertSee('aria-haspopup="menu"', escape: false);
        $response->assertSee('role="menuitemradio" aria-checked="true"', escape: false);
        $response->assertSeeText('Another rhythm, on their page');
        $response->assertSee(route('contacts.keepInTouch.update', ['vault' => $jim->vault, 'contact' => $jim]), escape: false);
    }

    #[Test]
    public function the_line_above_the_board_is_announced_and_the_removal_is_asked_first(): void
    {
        [$response] = $this->board();

        $response->assertSee('id="keep-in-touch-status" x-merge="update" role="status" aria-live="polite"', escape: false);
        $response->assertSee('aria-modal="true"', escape: false);
        $response->assertSee('aria-label="Stop keeping in touch?"', escape: false);
        $response->assertSeeText('Keep the rhythm');
    }

    #[Test]
    public function a_vault_without_contacts_explains_the_board_and_offers_to_add_somebody(): void
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $response = $this->actingAs($user)->get(route('vaults.keepInTouch.index', $vault));

        $response->assertOk();
        $response->assertSeeText('Nobody to keep in touch with yet');
        $response->assertSee('aria-label="How it works"', escape: false);
        $response->assertSee(route('contacts.new', $vault), escape: false);
        $response->assertDontSee('id="keep-in-touch-board"', escape: false);
    }

    #[Test]
    public function the_filter_has_a_label_of_its_own(): void
    {
        [$response] = $this->board();

        $response->assertSee('for="keep-in-touch-filter"', escape: false);
        $response->assertSee('name="query"', escape: false);
    }

    /** @return array{0: TestResponse, 1: Contact} */
    private function board(): array
    {
        $user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);
        $jim = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Jim', 'last_name' => 'Halpert']);
        ContactRhythm::factory()->create(['contact_id' => $jim->id, 'interval_count' => 1, 'interval_unit' => 'week']);

        return [$this->actingAs($user)->get(route('vaults.keepInTouch.index', $vault)), $jim];
    }
}
