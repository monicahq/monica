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
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ContactRhythmSnoozeControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_snoozes_from_the_contact_page_and_offers_to_undo_it(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        $user = User::factory()->create();
        $dwight = $this->contactWithRhythmOf($user);

        $this->actingAs($user)
            ->put(route('contacts.rhythm.snooze.update', ['vault' => $dwight->vault, 'contact' => $dwight]), [
                'until' => '2026-12-14',
            ])
            ->assertRedirect(route('contacts.show', ['vault' => $dwight->vault, 'contact' => $dwight]))
            ->assertSessionHas('rhythmSnoozed', true);

        $this->assertSame('2026-12-14', $dwight->rhythm->refresh()->snoozed_until?->toDateString());
    }

    #[Test]
    public function it_returns_to_the_keep_in_touch_page_with_a_confirmation(): void
    {
        Queue::fake();
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        $user = User::factory()->create();
        $dwight = $this->contactWithRhythmOf($user);

        $this->actingAs($user)
            ->put(route('contacts.rhythm.snooze.update', ['vault' => $dwight->vault, 'contact' => $dwight]), [
                'until' => '2026-12-14',
                'return' => 'needs_attention',
            ])
            ->assertRedirect(route('vaults.dashboard.keepInTouch', ['vault' => $dwight->vault]))
            ->assertSessionHas('status', 'Dwight Schrute is snoozed.');
    }

    #[Test]
    public function it_refuses_a_day_that_is_not_a_date(): void
    {
        $user = User::factory()->create();
        $dwight = $this->contactWithRhythmOf($user);

        $this->actingAs($user)
            ->put(route('contacts.rhythm.snooze.update', ['vault' => $dwight->vault, 'contact' => $dwight]), [
                'until' => 'next Monday',
            ])
            ->assertSessionHasErrors('until');
    }

    #[Test]
    public function it_relays_a_day_in_the_past_as_an_error_on_the_form(): void
    {
        CarbonImmutable::setTestNow('2026-12-07 10:00:00');

        $user = User::factory()->create();
        $dwight = $this->contactWithRhythmOf($user);

        $this->actingAs($user)
            ->put(route('contacts.rhythm.snooze.update', ['vault' => $dwight->vault, 'contact' => $dwight]), [
                'until' => '2026-12-01',
            ])
            ->assertSessionHasErrors(['until' => 'Choose a day after today.']);
    }

    #[Test]
    public function it_cancels_the_snooze(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $dwight = $this->contactWithRhythmOf($user, snoozedUntil: '2030-01-01');

        $this->actingAs($user)
            ->delete(route('contacts.rhythm.snooze.destroy', ['vault' => $dwight->vault, 'contact' => $dwight]))
            ->assertRedirect(route('contacts.show', ['vault' => $dwight->vault, 'contact' => $dwight]))
            ->assertSessionHas('status', 'Snooze cancelled.');

        $this->assertNull($dwight->rhythm->refresh()->snoozed_until);
    }

    #[Test]
    public function it_answers_not_found_through_another_vault_of_the_account(): void
    {
        $user = User::factory()->create();
        $dwight = $this->contactWithRhythmOf($user);
        $otherVault = Vault::factory()->create(['account_id' => $user->account_id]);

        $this->actingAs($user)
            ->delete(route('contacts.rhythm.snooze.destroy', ['vault' => $otherVault, 'contact' => $dwight]))
            ->assertNotFound();
    }

    private function contactWithRhythmOf(User $user, ?string $snoozedUntil = null): Contact
    {
        $vault = Vault::factory()->create(['account_id' => $user->account_id]);

        $contact = Contact::factory()->create([
            'account_id' => $user->account_id,
            'vault_id' => $vault->id,
            'structure_version_id' => StructureVersion::factory()->published()->create([
                'account_id' => $user->account_id,
            ]),
            'first_name' => 'Dwight',
            'last_name' => 'Schrute',
        ]);

        ContactRhythm::factory()->create(['contact_id' => $contact->id, 'snoozed_until' => $snoozedUntil]);

        return $contact;
    }
}
