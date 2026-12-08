<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Feature\Controllers\App\Vaults;

use App\Models\Contact;
use App\Models\ContactRhythm;
use App\Models\StructureVersion;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ContactRhythmControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_turns_keep_in_touch_on(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $pam = $this->contactOf($user);

        $this->actingAs($user)
            ->post(route('contacts.rhythm.create', ['vault' => $pam->vault, 'contact' => $pam]), [
                'frequency' => 'fortnightly',
            ])
            ->assertRedirect(route('contacts.show', ['vault' => $pam->vault, 'contact' => $pam]))
            ->assertSessionHas('status', 'Keep in touch is on.');

        $this->assertDatabaseHas('contact_rhythms', [
            'contact_id' => $pam->id,
            'interval_count' => 2,
            'interval_unit' => 'week',
        ]);
    }

    #[Test]
    public function it_asks_for_the_number_of_days_of_a_custom_rhythm(): void
    {
        $user = User::factory()->create();
        $pam = $this->contactOf($user);

        $this->actingAs($user)
            ->post(route('contacts.rhythm.create', ['vault' => $pam->vault, 'contact' => $pam]), [
                'frequency' => 'days',
            ])
            ->assertSessionHasErrors('days');

        $this->assertDatabaseCount('contact_rhythms', 0);
    }

    #[Test]
    public function it_refuses_an_unknown_rhythm(): void
    {
        $user = User::factory()->create();
        $pam = $this->contactOf($user);

        $this->actingAs($user)
            ->post(route('contacts.rhythm.create', ['vault' => $pam->vault, 'contact' => $pam]), [
                'frequency' => 'hourly',
            ])
            ->assertSessionHasErrors('frequency');
    }

    #[Test]
    public function it_relays_the_refusal_of_the_policy_on_the_form(): void
    {
        $user = User::factory()->create();
        $pam = $this->contactOf($user, isArchived: true);

        $this->actingAs($user)
            ->post(route('contacts.rhythm.create', ['vault' => $pam->vault, 'contact' => $pam]), [
                'frequency' => 'monthly',
            ])
            ->assertSessionHasErrors(['frequency' => 'Pam Beesly is archived, so Monica does not suggest reconnecting with them.']);
    }

    #[Test]
    public function it_changes_the_rhythm(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $pam = $this->contactOf($user);
        ContactRhythm::factory()->create(['contact_id' => $pam->id]);

        $this->actingAs($user)
            ->put(route('contacts.rhythm.update', ['vault' => $pam->vault, 'contact' => $pam]), [
                'frequency' => 'days',
                'days' => 10,
            ])
            ->assertRedirect(route('contacts.show', ['vault' => $pam->vault, 'contact' => $pam]))
            ->assertSessionHas('status', 'Rhythm changed.');

        $this->assertDatabaseHas('contact_rhythms', [
            'contact_id' => $pam->id,
            'interval_count' => 10,
            'interval_unit' => 'day',
        ]);
    }

    #[Test]
    public function it_returns_to_the_keep_in_touch_page_it_was_changed_from(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $pam = $this->contactOf($user);
        ContactRhythm::factory()->create(['contact_id' => $pam->id]);

        $this->actingAs($user)
            ->put(route('contacts.rhythm.update', ['vault' => $pam->vault, 'contact' => $pam]), [
                'frequency' => 'yearly',
                'return' => 'upcoming',
            ])
            ->assertRedirect(route('vaults.dashboard.keepInTouch.upcoming', ['vault' => $pam->vault]));
    }

    #[Test]
    public function it_turns_keep_in_touch_off(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $pam = $this->contactOf($user);
        $rhythm = ContactRhythm::factory()->create(['contact_id' => $pam->id]);

        $this->actingAs($user)
            ->delete(route('contacts.rhythm.destroy', ['vault' => $pam->vault, 'contact' => $pam]))
            ->assertRedirect(route('contacts.show', ['vault' => $pam->vault, 'contact' => $pam]))
            ->assertSessionHas('status', 'Keep in touch is off.');

        $this->assertModelMissing($rhythm);
    }

    #[Test]
    public function it_answers_not_found_through_another_vault_of_the_account(): void
    {
        $user = User::factory()->create();
        $pam = $this->contactOf($user);
        $otherVault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)
            ->post(route('contacts.rhythm.create', ['vault' => $otherVault, 'contact' => $pam]), [
                'frequency' => 'monthly',
            ])
            ->assertNotFound();
    }

    private function contactOf(User $user, bool $isArchived = false): Contact
    {
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        return Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'structure_version_id' => StructureVersion::factory()->published()->create([
                'account_id' => $user->account_id,
            ]),
            'first_name' => 'Pam',
            'last_name' => 'Beesly',
            'is_archived' => $isArchived,
        ]);
    }
}
