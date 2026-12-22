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

final class KeepInTouchUndoControllerTest extends TestCase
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
    public function it_undoes_the_last_move(): void
    {
        ContactRhythm::factory()->snoozedUntil('2026-12-20')->create(['contact_id' => $this->pam->id, 'interval_count' => 1, 'interval_unit' => 'week']);

        $this->actingAs($this->user)
            ->put(route('contacts.keepInTouch.update', ['vault' => $this->pam->vault, 'contact' => $this->pam]), ['lane' => 'undecided']);

        $this->assertDatabaseCount('contact_rhythms', 0);

        $this->actingAs($this->user)
            ->put(route('vaults.keepInTouch.undo', $this->pam->vault))
            ->assertRedirect(route('vaults.keepInTouch.index', $this->pam->vault))
            ->assertSessionHas('keep_in_touch_undone', true)
            ->assertSessionMissing('keep_in_touch_undo');

        $rhythm = $this->pam->rhythm()->firstOrFail();
        $this->assertSame(['week', '2026-12-20'], [$rhythm->interval_unit->value, $rhythm->snoozed_until?->toDateString()]);
    }

    #[Test]
    public function it_says_there_is_nothing_to_undo(): void
    {
        $this->actingAs($this->user)
            ->put(route('vaults.keepInTouch.undo', $this->pam->vault))
            ->assertSessionHasErrors(['lane' => 'There is nothing to undo.']);
    }

    #[Test]
    public function it_refuses_to_undo_a_move_made_in_another_vault(): void
    {
        $this->actingAs($this->user)
            ->put(route('contacts.keepInTouch.update', ['vault' => $this->pam->vault, 'contact' => $this->pam]), ['lane' => 'monthly']);

        $otherVault = Vault::factory()->create(['account_id' => $this->user->account_id]);

        $this->actingAs($this->user)
            ->put(route('vaults.keepInTouch.undo', $otherVault))
            ->assertNotFound();
    }

    #[Test]
    public function it_says_why_a_move_cannot_be_undone_once_the_contact_is_archived(): void
    {
        ContactRhythm::factory()->create(['contact_id' => $this->pam->id, 'interval_count' => 1, 'interval_unit' => 'week']);

        $this->actingAs($this->user)
            ->put(route('contacts.keepInTouch.update', ['vault' => $this->pam->vault, 'contact' => $this->pam]), ['lane' => 'undecided']);

        $this->pam->update(['is_archived' => true]);

        $this->actingAs($this->user)
            ->put(route('vaults.keepInTouch.undo', $this->pam->vault))
            ->assertRedirect(route('vaults.keepInTouch.index', $this->pam->vault))
            ->assertSessionHasErrors(['lane' => 'Pam Beesly is archived, so Monica does not suggest reconnecting with them.']);

        $this->assertDatabaseCount('contact_rhythms', 0);
    }
}
