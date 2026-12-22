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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Override;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ContactKeepInTouchControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Contact $pam;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        $this->user = User::factory()->create();
        $vault = Vault::factory()->create(['account_id' => $this->user->account_id]);
        $this->pam = Contact::factory()->create(['vault_id' => $vault->id, 'first_name' => 'Pam', 'last_name' => 'Beesly']);
    }

    #[Test]
    public function it_moves_somebody_and_says_so_with_a_way_to_undo(): void
    {
        $this->actingAs($this->user)
            ->put(route('contacts.keepInTouch.update', ['vault' => $this->pam->vault, 'contact' => $this->pam]), ['lane' => 'monthly'])
            ->assertRedirect(route('vaults.keepInTouch.index', $this->pam->vault))
            ->assertSessionHas('keep_in_touch_moved', $this->pam->id)
            ->assertSessionHas('keep_in_touch_undo');

        $this->assertDatabaseHas('contact_rhythms', ['contact_id' => $this->pam->id, 'interval_count' => 1, 'interval_unit' => 'month']);

        $this->actingAs($this->user)
            ->followingRedirects()
            ->put(route('contacts.keepInTouch.update', ['vault' => $this->pam->vault, 'contact' => $this->pam]), ['lane' => 'weekly'])
            ->assertSeeText('Pam Beesly: Every week.')
            ->assertSeeText('Undo');
    }

    #[Test]
    public function it_refuses_an_unknown_lane(): void
    {
        $this->actingAs($this->user)
            ->put(route('contacts.keepInTouch.update', ['vault' => $this->pam->vault, 'contact' => $this->pam]), ['lane' => 'hourly'])
            ->assertSessionHasErrors('lane');
    }

    #[Test]
    public function it_refuses_another_rhythm_on_the_status_line(): void
    {
        $this->actingAs($this->user)
            ->from(route('vaults.keepInTouch.index', $this->pam->vault))
            ->put(route('contacts.keepInTouch.update', ['vault' => $this->pam->vault, 'contact' => $this->pam]), ['lane' => 'days'])
            ->assertSessionHasErrors(['lane' => 'A number of days is chosen on the person’s page.']);

        $this->assertDatabaseCount('contact_rhythms', 0);
    }

    #[Test]
    public function it_answers_not_found_through_another_vault_of_the_account(): void
    {
        $otherVault = Vault::factory()->create(['account_id' => $this->user->account_id]);

        $this->actingAs($this->user)
            ->put(route('contacts.keepInTouch.update', ['vault' => $otherVault, 'contact' => $this->pam]), ['lane' => 'monthly'])
            ->assertNotFound();
    }

    #[Test]
    public function it_announces_nothing_for_a_move_to_the_lane_somebody_is_in(): void
    {
        ContactRhythm::factory()->create(['contact_id' => $this->pam->id, 'interval_count' => 1, 'interval_unit' => 'week']);

        $this->actingAs($this->user)
            ->put(route('contacts.keepInTouch.update', ['vault' => $this->pam->vault, 'contact' => $this->pam]), ['lane' => 'weekly'])
            ->assertRedirect(route('vaults.keepInTouch.index', $this->pam->vault))
            ->assertSessionMissing('keep_in_touch_moved')
            ->assertSessionMissing('keep_in_touch_undo');
    }
}
